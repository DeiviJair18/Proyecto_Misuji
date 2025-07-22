<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Save, User, ShoppingBag, DollarSign, Award } from 'lucide-vue-next';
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
}

interface Sale {
  id: number;
  user_id: number;
  product_id: number;
  total_amount: number;
  points_earned: number;
  created_at: string;
  updated_at: string;
  user: User;
  product: Product;
}

interface Props {
  sale: Sale;
  products: Product[];
  users: User[];
  errors: any;
}

const props = defineProps<Props>();
const page = usePage();

const form = ref({
  user_id: String(props.sale.user_id),
  product_id: String(props.sale.product_id),
  total_amount: props.sale.total_amount,
  points_earned: props.sale.points_earned,
});

function submit() {
  router.put(route('admin.ventas.update', props.sale), form.value);
}

function goBack() {
  router.visit(route('admin.ventas'));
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
        <h1 class="text-2xl font-bold">Editar Venta #{{ sale.id }}</h1>
      </div>

      <div class="max-w-2xl mx-auto">
        <div class="bg-card rounded-lg border p-6">
            <h2 class="text-lg font-semibold mb-6">Modificar Datos de la Venta</h2>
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
                        <option v-for="user in users" :key="user.id" :value="user.id">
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
                        <option v-for="product in products" :key="product.id" :value="product.id">
                            {{ product.name }}
                        </option>
                    </select>
                    <p v-if="page.props.errors.product_id" class="text-sm text-red-500 mt-1">{{ page.props.errors.product_id }}</p>
                </div>

                <!-- Total -->
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <DollarSign class="w-5 h-5 text-muted-foreground" />
                        <label for="total_amount" class="text-sm font-medium">Total</label>
                    </div>
                    <input
                        id="total_amount"
                        v-model.number="form.total_amount"
                        type="number"
                        min="0"
                        step="0.01"
                        class="w-full p-3 border rounded-lg bg-background"
                        required
                    />
                    <p v-if="page.props.errors.total_amount" class="text-sm text-red-500 mt-1">{{ page.props.errors.total_amount }}</p>
                </div>

                <!-- Puntos -->
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <Award class="w-5 h-5 text-muted-foreground" />
                        <label for="points_earned" class="text-sm font-medium">Puntos Ganados</label>
                    </div>
                    <input
                        id="points_earned"
                        v-model.number="form.points_earned"
                        type="number"
                        min="0"
                        class="w-full p-3 border rounded-lg bg-background"
                        required
                    />
                    <p v-if="page.props.errors.points_earned" class="text-sm text-red-500 mt-1">{{ page.props.errors.points_earned }}</p>
                </div>

                <!-- Botones -->
                <div class="flex justify-end gap-3 pt-4">
                    <button
                        type="button"
                        @click="goBack"
                        class="px-4 py-2 border rounded-lg hover:bg-muted transition"
                    >
                        Cancelar
                    </button>
                    <button
                        type="submit"
                        class="flex items-center gap-2 px-4 py-2 bg-primary text-primary-foreground rounded-lg hover:bg-primary/90 transition"
                    >
                        <Save class="w-4 h-4" />
                        Actualizar Venta
                    </button>
                </div>
            </form>
        </div>
      </div>
    </div>
  </AppLayout>
</template> 