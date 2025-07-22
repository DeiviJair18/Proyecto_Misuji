<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import {
  Edit,
  Trash,
  Plus,
  PackageSearch,
  Star,
  Coins,
  TrendingUp,
  Calendar,
  DollarSign,
  Ruler,
  CheckCircle,
  XCircle,
  Eye,
  Heart,
  ShoppingCart,
  Tag
} from 'lucide-vue-next';
import { ref, computed } from 'vue';
import CreateProductForm from './Create.vue';
import ProductForm from './ProductForm.vue';

defineProps({
  products: Object, // Cambiado a Object porque ahora es paginado
  stateOptions: Object,
  categories: Array,
  tags: Array
});

const showCreateModal = ref(false);
const showEditModal = ref(false);
const productToEdit = ref(null);
const showDeleteAlert = ref(false);
const productToDelete = ref(null);
// Obtener el modo de vista de la URL o usar 'cards' por defecto
const urlParams = new URLSearchParams(window.location.search);
const viewMode = ref(urlParams.get('view') || 'cards'); // cards o table
const showImageModal = ref(false);
const selectedProduct = ref(null);

const page = usePage()
const toastMessage = ref('')
const showToast = ref(false)

const successMessage = computed(() => page.props.flash?.success)

function openCreateModal() {
  showCreateModal.value = true;
}
function closeCreateModal() {
  showCreateModal.value = false;
}
function showSuccessToast(message: string) {
  toastMessage.value = message
  showToast.value = true
  setTimeout(() => {
    showToast.value = false
    toastMessage.value = ''
  }, 2500)
}
function handleProductCreated() {
  closeCreateModal()
  if (successMessage.value) {
    showSuccessToast(successMessage.value)
  }
  setTimeout(() => {
    window.location.reload()
  }, 2505)
}
function openEditModal(product: any) {
  productToEdit.value = product;
  showEditModal.value = true;
  // Cerrar el modal de vista de imagen si está abierto
  if (showImageModal.value) {
    closeImageModal();
  }
}
function closeEditModal() {
  showEditModal.value = false;
  productToEdit.value = null;
}
function handleProductUpdated() {
  closeEditModal()
  if (successMessage.value) {
    showSuccessToast(successMessage.value)
  }
  setTimeout(() => {
    window.location.reload()
  }, 2505)
}
function openDeleteAlert(product: any) {
  productToDelete.value = product;
  showDeleteAlert.value = true;
}
function closeDeleteAlert() {
  showDeleteAlert.value = false;
  productToDelete.value = null;
}

function openImageModal(product: any) {
  selectedProduct.value = product;
  showImageModal.value = true;
}

function closeImageModal() {
  showImageModal.value = false;
  selectedProduct.value = null;
}

function confirmDelete() {
  if (productToDelete.value) {
    router.delete(route('productos.destroy', productToDelete.value.id), {
      onSuccess: () => {
        closeDeleteAlert();
        window.location.reload();
      }
    });
  }
}

// Simulación de campos extra para la vista de tabla
function getCategory(product: any) {
  if (product.category && typeof product.category === 'object') {
    return product.category.name || 'Sin categoría';
  }
  return product.category || 'Sin categoría';
}
function getStock(product: any) {
  return product.stock ?? 10;
}
function getType(product: any) {
  return product.type || 'Normal';
}
function isBestSeller(product: any) {
  return product.is_best_seller || false;
}
function hasMiCoins(product: any) {
  return product.has_micoins || false;
}
function getEstado(product: any) {
  const stateOptions = {
    1: 'Activo',
    2: 'Agotado',
    3: 'Otro'
  };
  return stateOptions[product.state] || 'Desconocido';
}

// Función para formatear fecha
function formatDate(dateString: string) {
  const date = new Date(dateString);
  return date.toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
}

// Función para obtener el color del estado
function getEstadoColor(state: number) {
  switch (state) {
    case 1: return 'text-green-600';
    case 2: return 'text-red-600';
    case 3: return 'text-yellow-600';
    default: return 'text-gray-600';
  }
}

// Función para obtener el color del stock
function getStockColor(stock: number) {
  if (stock > 10) return 'text-green-600';
  if (stock > 0) return 'text-yellow-600';
  return 'text-red-600';
}

// Función para cambiar el modo de vista y actualizar la URL
function changeViewMode(mode: string) {
  viewMode.value = mode;
  const url = new URL(window.location.href);
  url.searchParams.set('view', mode);
  window.history.replaceState({}, '', url.toString());
}
</script>

<template>
  <AppLayout>
    <div class="p-6">
      <transition name="fade">
        <div v-if="showToast" class="fixed top-6 right-6 z-50 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg animate-fade-in flex items-center gap-2">
          <CheckCircle class="w-5 h-5" />
          {{ toastMessage }}
        </div>
      </transition>

      <!-- Controles de vista -->
      <div class="flex justify-end mb-6 gap-2">
        <button
          class="flex items-center gap-2 px-4 py-2 rounded-lg border transition-all duration-200 hover:shadow-md"
          :class="viewMode === 'cards' ? 'bg-primary text-white border-primary shadow-md' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
          @click="changeViewMode('cards')"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
          </svg>
          Tarjetas
        </button>
        <button
          class="flex items-center gap-2 px-4 py-2 rounded-lg border transition-all duration-200 hover:shadow-md"
          :class="viewMode === 'table' ? 'bg-primary text-white border-primary shadow-md' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
          @click="changeViewMode('table')"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <rect x="3" y="5" width="18" height="2" rx="1"/>
            <rect x="3" y="11" width="18" height="2" rx="1"/>
            <rect x="3" y="17" width="18" height="2" rx="1"/>
          </svg>
          Tabla
        </button>
      </div>

      <!-- Header -->
      <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold flex items-center gap-3">
          <PackageSearch class="w-8 h-8 text-primary" />
          Gestión de Productos
        </h1>
        <button
          type="button"
          class="flex items-center gap-2 bg-primary text-primary-foreground px-6 py-3 rounded-lg hover:bg-primary/90 transition-all duration-200 shadow-lg hover:shadow-xl"
          @click="openCreateModal"
        >
          <Plus class="w-5 h-5" />
          Nuevo Producto
        </button>
      </div>

      <!-- Vista de Cards -->
      <div v-if="viewMode === 'cards'" class="bg-card rounded-xl border p-6 shadow-lg">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
          <div
            v-for="product in products.data"
            :key="product.id"
            class="group relative bg-background rounded-xl border border-border p-6 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 overflow-hidden"
          >
            <!-- Badges de estado -->
            <div class="absolute top-3 right-3 flex flex-col gap-1">
              <div v-if="isBestSeller(product)" class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                <Star class="w-3 h-3 fill-current" />
                Top
              </div>
              <div v-if="hasMiCoins(product)" class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                <Coins class="w-3 h-3" />
                MiCoins
              </div>
            </div>

            <!-- Imagen del producto -->
            <div class="relative mb-4">
              <img
                :src="'/' + product.image_url"
                :alt="product.name"
                class="w-full h-48 object-cover rounded-lg border-2 border-border group-hover:border-primary/50 transition-colors duration-200"
                v-if="product.image_url"
              />
              <div v-else class="w-full h-48 bg-gray-100 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center">
                <PackageSearch class="w-12 h-12 text-gray-400" />
              </div>

              <!-- Overlay de acciones -->
              <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-200 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100">
                <div class="flex gap-2">
                  <button 
                    @click="openImageModal(product)"
                    class="bg-white/90 hover:bg-white text-gray-800 p-2 rounded-full shadow-lg transition-all duration-200 hover:scale-110"
                    title="Ver imagen más grande"
                  >
                    <Eye class="w-4 h-4" />
                  </button>
                  <button class="bg-white/90 hover:bg-white text-blue-600 p-2 rounded-full shadow-lg transition-all duration-200 hover:scale-110">
                    <Heart class="w-4 h-4" />
                  </button>
                  <button class="bg-white/90 hover:bg-white text-green-600 p-2 rounded-full shadow-lg transition-all duration-200 hover:scale-110">
                    <ShoppingCart class="w-4 h-4" />
                  </button>
                </div>
              </div>
            </div>

            <!-- Información del producto -->
            <div class="space-y-3">
              <h3 class="font-bold text-lg text-foreground group-hover:text-primary transition-colors duration-200 line-clamp-2">
                {{ product.name }}
              </h3>

              <!-- Categoría -->
              <div v-if="product.category" class="text-xs text-blue-700 font-semibold flex items-center gap-1">
                <Tag class="w-4 h-4" />
                {{ product.category.name }}
              </div>

              <p class="text-sm text-muted-foreground line-clamp-2">
                {{ product.description }}
              </p>

              <!-- Etiquetas -->
              <div v-if="product.tags && product.tags.length" class="flex flex-wrap gap-2 mt-1">
                <span v-for="tag in product.tags" :key="tag.id" class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs font-medium">
                  #{{ tag.name }}
                </span>
              </div>

              <!-- Precio -->
              <div class="flex items-center gap-2">
                <DollarSign class="w-4 h-4 text-green-600" />
                <span class="text-xl font-bold text-green-600">S/ {{ product.price }}</span>
              </div>

              <!-- Detalles del producto -->
              <div class="grid grid-cols-2 gap-3 text-sm">
                <div class="flex items-center gap-2">
                  <Ruler class="w-4 h-4 text-muted-foreground" />
                  <span class="text-muted-foreground">Tamaño:</span>
                  <span class="font-medium">{{ product.size }}</span>
                </div>

                <div class="flex items-center gap-2">
                  <TrendingUp class="w-4 h-4 text-muted-foreground" />
                  <span class="text-muted-foreground">Puntos:</span>
                  <span class="font-medium">{{ product.points }}</span>
                </div>

                <div class="flex items-center gap-2">
                  <CheckCircle v-if="product.state === 1" class="w-4 h-4 text-green-600" />
                  <XCircle v-else-if="product.state === 2" class="w-4 h-4 text-red-600" />
                  <div v-else class="w-4 h-4 text-yellow-600">●</div>
                  <span class="text-muted-foreground">Estado:</span>
                  <span :class="getEstadoColor(product.state)" class="font-medium">{{ getEstado(product) }}</span>
                </div>

                <div class="flex items-center gap-2">
                  <PackageSearch class="w-4 h-4 text-muted-foreground" />
                  <span class="text-muted-foreground">Stock:</span>
                  <span :class="getStockColor(getStock(product))" class="font-medium">{{ getStock(product) }}</span>
                </div>
              </div>

              <!-- Fecha de creación -->
              <div class="flex items-center gap-2 text-xs text-muted-foreground pt-2 border-t border-border">
                <Calendar class="w-3 h-3" />
                <span>Creado: {{ formatDate(product.created_at) }}</span>
              </div>

              <!-- Acciones -->
              <div class="flex gap-2 pt-3">
                <button
                  @click="openEditModal(product)"
                  class="flex-1 flex items-center justify-center gap-2 bg-blue-50 hover:bg-blue-100 text-blue-700 px-3 py-2 rounded-lg transition-all duration-200 hover:shadow-md"
                >
                  <Edit class="w-4 h-4" />
                  Editar
                </button>
                <button
                  @click="openDeleteAlert(product)"
                  class="flex-1 flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-700 px-3 py-2 rounded-lg transition-all duration-200 hover:shadow-md"
                >
                  <Trash class="w-4 h-4" />
                  Eliminar
                </button>
              </div>
            </div>
          </div>

          <!-- Estado vacío -->
          <div v-if="products.data && products.data.length === 0" class="col-span-full text-center text-muted-foreground py-16 flex flex-col items-center gap-4">
            <div class="bg-gray-100 p-6 rounded-full">
              <PackageSearch class="w-16 h-16 text-gray-400" />
            </div>
            <div class="space-y-2">
              <h3 class="text-xl font-semibold">No hay productos registrados</h3>
              <p class="text-sm">Comienza agregando tu primer producto</p>
            </div>
            <button
              @click="openCreateModal"
              class="flex items-center gap-2 bg-primary text-primary-foreground px-4 py-2 rounded-lg hover:bg-primary/90 transition-all duration-200"
            >
              <Plus class="w-4 h-4" />
              Agregar Producto
            </button>
          </div>
        </div>
        
        <!-- Paginación para vista de cards -->
        <div v-if="products.data && products.data.length > 0" class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
          <div class="text-sm text-gray-700">
            Mostrando {{ products.from }} a {{ products.to }} de {{ products.total }} productos
          </div>
          <div class="flex items-center gap-2">
            <Link
              v-if="products.prev_page_url"
              :href="products.prev_page_url + (viewMode === 'cards' ? '&view=cards' : '&view=table')"
              class="px-4 py-2 text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
              preserve-scroll
            >
              ← Anterior
            </Link>
            <span class="px-3 py-2 text-sm text-gray-600">
              Página {{ products.current_page }} de {{ products.last_page }}
            </span>
            <Link
              v-if="products.next_page_url"
              :href="products.next_page_url + (viewMode === 'cards' ? '&view=cards' : '&view=table')"
              class="px-4 py-2 text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
              preserve-scroll
            >
              Siguiente →
            </Link>
          </div>
        </div>
      </div>

      <!-- Vista de Tabla -->
      <div v-else class="bg-card rounded-xl border p-6 shadow-lg overflow-x-auto">
        <table class="min-w-full bg-white border rounded-lg shadow">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left font-bold">Producto</th>
              <th class="px-4 py-3 text-left font-bold">Categoría</th>
              <th class="px-4 py-3 text-center font-bold">Precio</th>
              <th class="px-4 py-3 text-center font-bold">Stock</th>
              <th class="px-4 py-3 text-center font-bold">Tipo</th>
              <th class="px-4 py-3 text-center font-bold">Estado</th>
              <th class="px-4 py-3 text-center font-bold">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="product in products.data" :key="product.id" class="border-b hover:bg-gray-50">
              <td class="flex items-center gap-3 py-2">
                <img :src="'/' + product.image_url" class="w-12 h-12 object-cover rounded border" v-if="product.image_url" />
                <div>
                  <div class="font-semibold">{{ product.name }}</div>
                  <div class="text-xs text-gray-500 flex gap-2">
                    <span v-if="isBestSeller(product)" class="text-yellow-600 flex items-center gap-1">
                      <Star class="w-3 h-3 fill-current" />
                      Más vendido
                    </span>
                    <span v-if="hasMiCoins(product)" class="text-red-600 flex items-center gap-1">
                      <Coins class="w-3 h-3" />
                      MiCoins
                    </span>
                  </div>
                </div>
              </td>
              <td>{{ getCategory(product) }}</td>
              <td class="font-bold text-gray-800 text-center">
                <div class="flex items-center justify-center gap-1">
                  <DollarSign class="w-4 h-4 text-green-600" />
                  {{ product.price }}
                </div>
              </td>
              <td class="text-center">
                <span :class="getStockColor(getStock(product))" class="flex items-center justify-center gap-1">
                  <PackageSearch class="w-4 h-4" />
                  {{ getStock(product) }}
                </span>
              </td>
              <td class="text-center">
                <span
                  :class="{
                    'bg-gray-200 text-gray-700 px-2 py-1 rounded-full text-xs': getType(product) === 'Normal',
                    'bg-purple-100 text-purple-700 px-2 py-1 rounded-full text-xs': getType(product) === 'Exclusivo',
                    'bg-blue-100 text-blue-700 px-2 py-1 rounded-full text-xs': getType(product) === 'Preventa'
                  }"
                >
                  {{ getType(product) }}
                </span>
              </td>
              <td class="text-center">
                <span :class="getEstadoColor(product.state)" class="flex items-center justify-center gap-1">
                  <CheckCircle v-if="product.state === 1" class="w-4 h-4" />
                  <XCircle v-else-if="product.state === 2" class="w-4 h-4" />
                  <div v-else class="w-4 h-4">●</div>
                  {{ getEstado(product) }}
                </span>
              </td>
              <td class="text-center">
                <div class="flex gap-2 justify-center">
                  <button 
                    @click="openImageModal(product)" 
                    class="text-gray-500 hover:text-gray-700 p-1 rounded hover:bg-gray-50"
                    title="Ver imagen"
                  >
                    <Eye class="w-4 h-4" />
                  </button>
                  <button class="text-yellow-500 hover:text-yellow-600 p-1 rounded hover:bg-yellow-50">
                    <Star class="w-4 h-4" />
                  </button>
                  <button @click="openEditModal(product)" class="text-blue-500 hover:text-blue-600 p-1 rounded hover:bg-blue-50">
                    <Edit class="w-4 h-4" />
                  </button>
                  <button @click="openDeleteAlert(product)" class="text-red-500 hover:text-red-600 p-1 rounded hover:bg-red-50">
                    <Trash class="w-4 h-4" />
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="products.data && products.data.length === 0">
              <td colspan="8" class="text-center text-muted-foreground py-12">
                <div class="flex flex-col items-center gap-2">
                  <PackageSearch class="w-12 h-12 text-gray-400" />
                  <span>No hay productos registrados.</span>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        
        <!-- Paginación -->
        <div v-if="products.data && products.data.length > 0" class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
          <div class="text-sm text-gray-700">
            Mostrando {{ products.from }} a {{ products.to }} de {{ products.total }} productos
          </div>
          <div class="flex items-center gap-2">
            <Link
              v-if="products.prev_page_url"
              :href="products.prev_page_url + (viewMode === 'cards' ? '&view=cards' : '&view=table')"
              class="px-4 py-2 text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
              preserve-scroll
            >
              ← Anterior
            </Link>
            <span class="px-3 py-2 text-sm text-gray-600">
              Página {{ products.current_page }} de {{ products.last_page }}
            </span>
            <Link
              v-if="products.next_page_url"
              :href="products.next_page_url + (viewMode === 'cards' ? '&view=cards' : '&view=table')"
              class="px-4 py-2 text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
              preserve-scroll
            >
              Siguiente →
            </Link>
          </div>
        </div>
      </div>

      <!-- Modal para crear producto -->
      <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="bg-card rounded-xl shadow-2xl border border-border w-full max-w-4xl max-h-[90vh] overflow-y-auto relative">
          <button @click="closeCreateModal" class="absolute top-4 right-4 z-10 text-2xl text-gray-500 hover:text-gray-700 hover:bg-gray-100 bg-white rounded-full w-10 h-10 flex items-center justify-center shadow-md transition-all duration-200 font-bold">&times;</button>
          <ProductForm @close="closeCreateModal" @created="handleProductCreated" :stateOptions="stateOptions" :categories="categories" :tags="tags" />
        </div>
      </div>

      <!-- Modal para editar producto -->
      <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="bg-card rounded-xl shadow-2xl border border-border w-full max-w-4xl max-h-[90vh] overflow-y-auto relative">
          <button @click="closeEditModal" class="absolute top-4 right-4 z-10 text-2xl text-gray-500 hover:text-gray-700 hover:bg-gray-100 bg-white rounded-full w-10 h-10 flex items-center justify-center shadow-md transition-all duration-200 font-bold">&times;</button>
          <ProductForm :product="productToEdit" @close="closeEditModal" @updated="handleProductUpdated" :stateOptions="stateOptions" :categories="categories" :tags="tags" />
        </div>
      </div>

      <!-- Alerta de confirmación para eliminar -->
      <div v-if="showDeleteAlert" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-card rounded-xl shadow-2xl border border-border max-w-sm w-full p-6 text-center relative">
          <button @click="closeDeleteAlert" class="absolute top-2 right-2 text-xl text-muted-foreground hover:text-primary">&times;</button>
          <div class="bg-red-100 p-4 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
            <Trash class="w-8 h-8 text-red-600" />
          </div>
          <h3 class="text-xl font-bold mb-4">¿Eliminar producto?</h3>
          <p class="mb-6 text-muted-foreground">¿Estás seguro de que deseas eliminar <span class="font-semibold text-foreground">{{ productToDelete?.name }}</span>? Esta acción no se puede deshacer.</p>
          <div class="flex justify-center gap-4">
            <button @click="closeDeleteAlert" class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors duration-200">
              Cancelar
            </button>
            <button @click="confirmDelete" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition-colors duration-200">
              Eliminar
            </button>
          </div>
        </div>
      </div>

      <!-- Modal de vista de imagen -->
      <div v-if="showImageModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden relative">
          <!-- Header del modal -->
          <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
              <div class="p-2 bg-blue-100 rounded-lg">
                <Eye class="w-5 h-5 text-blue-600" />
              </div>
              <div>
                <h3 class="text-xl font-bold text-gray-900">{{ selectedProduct?.name }}</h3>
                <p class="text-sm text-gray-600">Vista previa de la imagen</p>
              </div>
            </div>
            <button 
              @click="closeImageModal"
              class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-200"
              title="Cerrar"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>

          <!-- Contenido del modal -->
          <div class="p-6">
            <div class="flex flex-col lg:flex-row gap-6">
              <!-- Imagen grande -->
              <div class="flex-1">
                <div class="relative bg-gray-100 rounded-lg overflow-hidden">
                  <img 
                    :src="'/' + selectedProduct?.image_url" 
                    :alt="selectedProduct?.name"
                    class="w-full h-auto max-h-[500px] object-contain"
                    v-if="selectedProduct?.image_url"
                  />
                  <div v-else class="w-full h-96 flex items-center justify-center">
                    <div class="text-center">
                      <PackageSearch class="w-16 h-16 text-gray-400 mx-auto mb-4" />
                      <p class="text-gray-500">No hay imagen disponible</p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Información del producto -->
              <div class="lg:w-80 space-y-4">
                <div>
                  <h4 class="font-semibold text-gray-900 mb-2">Información del Producto</h4>
                  <div class="space-y-3">
                    <div>
                      <span class="text-sm text-gray-500">Nombre:</span>
                      <p class="font-medium">{{ selectedProduct?.name }}</p>
                    </div>
                    
                    <div v-if="selectedProduct?.description">
                      <span class="text-sm text-gray-500">Descripción:</span>
                      <p class="text-sm">{{ selectedProduct?.description }}</p>
                    </div>

                    <div v-if="selectedProduct?.category">
                      <span class="text-sm text-gray-500">Categoría:</span>
                      <p class="font-medium text-blue-600">{{ selectedProduct?.category?.name }}</p>
                    </div>

                    <div v-if="selectedProduct?.tags && selectedProduct?.tags.length">
                      <span class="text-sm text-gray-500">Etiquetas:</span>
                      <div class="flex flex-wrap gap-2 mt-1">
                        <span v-for="tag in selectedProduct?.tags" :key="tag.id" class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full text-xs font-medium">
                          #{{ tag.name }}
                        </span>
                      </div>
                    </div>

                    <div>
                      <span class="text-sm text-gray-500">Precio:</span>
                      <p class="font-bold text-green-600 text-lg">S/ {{ selectedProduct?.price }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-sm">
                      <div>
                        <span class="text-gray-500">Tamaño:</span>
                        <p class="font-medium">{{ selectedProduct?.size }}</p>
                      </div>
                      <div>
                        <span class="text-gray-500">Puntos:</span>
                        <p class="font-medium">{{ selectedProduct?.points }}</p>
                      </div>
                      <div>
                        <span class="text-gray-500">Stock:</span>
                        <p class="font-medium">{{ selectedProduct?.stock }}</p>
                      </div>
                      <div>
                        <span class="text-gray-500">Estado:</span>
                        <p class="font-medium" :class="getEstadoColor(selectedProduct?.state)">
                          {{ getEstado(selectedProduct) }}
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Footer del modal -->
          <div class="flex justify-end gap-3 p-6 border-t border-gray-200">
            <button 
              @click="closeImageModal"
              class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200"
            >
              Cerrar
            </button>
            <button 
              @click="openEditModal(selectedProduct)"
              class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center gap-2"
            >
              <Edit class="w-4 h-4" />
              Editar Producto
            </button>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.animate-fade-in {
  animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>

