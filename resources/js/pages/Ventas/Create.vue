<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Save, User, ShoppingBag, Hash } from 'lucide-vue-next';
import { formatCurrency } from '@/lib/utils';

interface User {
  id: number;
  name: string;
  email: string;
}

interface Product {
  id: number;
  name: string;
  price: number;
  points: number;
  stock: number;
}

interface Props {
  products: Product[];
  users: User[];
  errors: any;
}

const props = defineProps<Props>();

const form = ref({
  user_id: '',
  product_id: '',
  quantity: 1,
});

const page = usePage();

const selectedProduct = computed(() => {
  return props.products.find(p => p.id == form.value.product_id);
});

const totalAmount = computed(() => {
  if (!selectedProduct.value) return 0;
  return selectedProduct.value.price * form.value.quantity;
});

const pointsEarned = computed(() => {
  if (!selectedProduct.value) return 0;
  return selectedProduct.value.points * form.value.quantity;
});

const isStockExceeded = computed(() => {
    if(!selectedProduct.value) return false;
    return form.value.quantity > selectedProduct.value.stock;
});

const canSubmit = computed(() => {
  return form.value.user_id && form.value.product_id && form.value.quantity > 0 && !isStockExceeded.value;
});

function submit() {
    if (!canSubmit.value) return;
    router.post(route('admin.ventas.store'), form.value);
}

function goBack() {
  router.visit(route('admin.ventas.index'));
}
</script>

<template>
  <AppLayout>
    <div class="p-6">
      <div class="flex items-center gap-4 mb-6">
        <button
          @click="goBack"
          class="flex items-center gap-2 text-muted-foreground hover:text-foreground transition"
        >
          <ArrowLeft class="w-4 h-4" />
          Volver
        </button>
        <h1 class="text-2xl font-bold">Nueva Venta</h1>
      </div>

      <div class="max-w-2xl mx-auto">
        <div class="bg-card rounded-lg border p-6">
          <form @submit.prevent="submit" class="space-y-6">
            <!-- Usuario -->
            <div>
              <div class="flex items-center gap-2 mb-2">
                <User class="w-5 h-5 text-muted-foreground" />
                <label for="user_id" class="text-sm font-medium">Usuario</label>
              </div>
              <select
                id="user_id"
                v-model="form.user_id"
                class="w-full p-3 border rounded-lg bg-background"
                required
              >
                <option disabled value="">Seleccionar usuario</option>
                <option
                  v-for="user in users"
                  :key="user.id"
                  :value="user.id"
                >
                  {{ user.name }} ({{ user.email }})
                </option>
              </select>
              <p v-if="page.props.errors.user_id" class="text-sm text-red-500 mt-1">{{ page.props.errors.user_id }}</p>
            </div>

            <!-- Producto -->
            <div>
              <div class="flex items-center gap-2 mb-2">
                <ShoppingBag class="w-5 h-5 text-muted-foreground" />
                <label for="product_id" class="text-sm font-medium">Producto</label>
              </div>
              <select
                id="product_id"
                v-model="form.product_id"
                class="w-full p-3 border rounded-lg bg-background"
                required
              >
                <option disabled value="">Seleccionar producto</option>
                <option
                  v-for="product in products"
                  :key="product.id"
                  :value="product.id"
                >
                  {{ product.name }} - {{ formatCurrency(product.price) }} (Stock: {{ product.stock }})
                </option>
              </select>
               <p v-if="page.props.errors.product_id" class="text-sm text-red-500 mt-1">{{ page.props.errors.product_id }}</p>
            </div>

            <!-- Cantidad -->
            <div>
              <div class="flex items-center gap-2 mb-2">
                <Hash class="w-5 h-5 text-muted-foreground" />
                <label for="quantity" class="text-sm font-medium">Cantidad</label>
              </div>
              <input
                id="quantity"
                v-model.number="form.quantity"
                type="number"
                min="1"
                :max="selectedProduct?.stock || 1"
                class="w-full p-3 border rounded-lg bg-background"
                required
              />
              <p v-if="selectedProduct && isStockExceeded" class="text-sm text-red-500 mt-1">
                La cantidad excede el stock disponible ({{ selectedProduct.stock }}).
              </p>
               <p v-else-if="selectedProduct" class="text-sm text-muted-foreground mt-1">
                Stock disponible: {{ selectedProduct.stock }}
              </p>
              <p v-if="page.props.errors.quantity" class="text-sm text-red-500 mt-1">{{ page.props.errors.quantity }}</p>
            </div>

            <!-- Resumen -->
            <div v-if="selectedProduct" class="bg-muted p-4 rounded-lg">
              <h3 class="font-medium mb-2">Resumen de la venta</h3>
              <div class="space-y-1 text-sm">
                <div class="flex justify-between">
                  <span>Producto:</span>
                  <span>{{ selectedProduct.name }}</span>
                </div>
                <div class="flex justify-between">
                  <span>Precio unitario:</span>
                  <span>{{ formatCurrency(selectedProduct.price) }}</span>
                </div>
                <div class="flex justify-between">
                  <span>Cantidad:</span>
                  <span>{{ form.quantity }}</span>
                </div>
                <div class="flex justify-between font-medium border-t pt-1 mt-1">
                  <span>Total:</span>
                  <span>{{ formatCurrency(totalAmount) }}</span>
                </div>
                <div class="flex justify-between">
                  <span>Puntos a ganar:</span>
                  <span>{{ pointsEarned }}</span>
                </div>
              </div>
            </div>

            <!-- Botones -->
            <div class="flex justify-end gap-3">
              <button
                type="button"
                @click="goBack"
                class="px-4 py-2 border rounded-lg hover:bg-muted transition"
              >
                Cancelar
              </button>
              <button
                type="submit"
                :disabled="!canSubmit"
                class="flex items-center gap-2 px-4 py-2 bg-primary text-primary-foreground rounded-lg hover:bg-primary/90 transition disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <Save class="w-4 h-4" />
                Crear Venta
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AppLayout>
</template> 