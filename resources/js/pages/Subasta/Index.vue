<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { ref, computed } from 'vue';
import { Edit, Trash, Plus, Image as ImageIcon } from 'lucide-vue-next';
import { Link, router, usePage } from '@inertiajs/vue3';

interface Auction {
  id: number;
  product_id: number;
  product?: {
    id: number;
    name: string;
    description?: string;
    image_url?: string;
  };
  start_date: string;
  end_date: string;
  highest_bid: number;
  status: string;
  created_at: string;
  updated_at: string;
}

const page = usePage();
const products = computed(() => page.props.products || []);
const auctions = computed<Auction[]>(() => page.props.auctions || []);

console.log('Subastas recibidas:', auctions.value);
console.log('Productos recibidos:', products);

const showModal = ref(false);
const isEdit = ref(false);
const form = ref<Partial<Auction>>({
  product_id: 0,
  start_date: '',
  end_date: '',
  highest_bid: 0,
  status: 'active',
});

const showDeleteModal = ref(false);
const auctionToDeleteId = ref<number | null>(null);
const isDeleting = ref(false);

const viewMode = ref<'cards' | 'table'>('cards');

function openCreate() {
  isEdit.value = false;
  showModal.value = true;
  form.value = {
    product_id: 0,
    start_date: '',
    end_date: '',
    highest_bid: 0,
    status: 'active',
  };
}

function openEdit(auction: Auction) {
  isEdit.value = true;
  form.value = {
    id: auction.id,
    product_id: auction.product_id,
    start_date: formatForInput(auction.start_date),
    end_date: formatForInput(auction.end_date),
    highest_bid: auction.highest_bid,
    status: auction.status,
  };
  showModal.value = true;
}

function saveAuction() {
  if (isEdit.value) {
    router.put(route('admin.auctions.update', form.value.id), form.value, {
      preserveScroll: true,
      onSuccess: () => {
        showModal.value = false;
      }
    });
  } else {
    router.post(route('admin.auctions.store'), form.value, {
      preserveScroll: true,
      onSuccess: () => {
        showModal.value = false;
      }
    });
  }
}

function confirmDelete(id: number) {
  if (isDeleting.value) return;
  auctionToDeleteId.value = id;
  showDeleteModal.value = true;
}

function deleteAuction() {
  if (!auctionToDeleteId.value || isDeleting.value) return;
  isDeleting.value = true;
  router.delete(route('admin.auctions.destroy', auctionToDeleteId.value), {
    preserveScroll: true,
    onSuccess: () => {
      // La lista se actualizará automáticamente gracias a la reactividad de Inertia
    },
    onError: () => {
      // Opcional: manejar el error, por ejemplo, con un toast
      console.error('Error al eliminar la subasta.');
    },
    onFinish: () => {
      isDeleting.value = false;
      showDeleteModal.value = false;
      auctionToDeleteId.value = null;
    }
  });
}

function formatForInput(dateString: string): string {
  if (!dateString) return '';
  const date = new Date(dateString);
  const year = date.getFullYear();
  const month = (date.getMonth() + 1).toString().padStart(2, '0');
  const day = date.getDate().toString().padStart(2, '0');
  const hours = date.getHours().toString().padStart(2, '0');
  const minutes = date.getMinutes().toString().padStart(2, '0');
  return `${year}-${month}-${day}T${hours}:${minutes}`;
}

function formatDate(dateString: string) {
  return new Date(dateString).toLocaleDateString('es-ES', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit'
  });
}

function getStatusColor(status: string) {
  switch (status.toLowerCase()) {
    case 'active':
    case 'activa':
      return 'text-green-600 bg-green-100';
    case 'finished':
    case 'finalizada':
      return 'text-red-600 bg-red-100';
    case 'pending':
    case 'pendiente':
      return 'text-yellow-600 bg-yellow-100';
    default:
      return 'text-gray-600 bg-gray-100';
  }
}

function getImageUrl(imageUrl: string | undefined) {
  if (!imageUrl) return null;
  const fullUrl = `/${imageUrl}`;
  console.log('URL de imagen:', fullUrl);
  return fullUrl;
}

function formatCurrency(amount: number) {
  return `S/ ${amount.toLocaleString('es-PE', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}
</script>

<template>
  <AppLayout>
    <div class="p-4 sm:p-6">
      <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-4">
        <h1 class="text-2xl font-extrabold tracking-tight text-gray-800">Gestión de Subastas</h1>
        <div class="flex gap-2 items-center">
          <button
            :class="viewMode === 'cards' ? 'bg-black text-white' : 'bg-white text-gray-700 border'"
            class="flex items-center gap-2 px-4 py-2 rounded-xl font-semibold shadow-sm border border-gray-200 hover:bg-gray-900 hover:text-white transition"
            @click="viewMode = 'cards'"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/></svg>
            Tarjetas
          </button>
          <button
            :class="viewMode === 'table' ? 'bg-black text-white' : 'bg-white text-gray-700 border'"
            class="flex items-center gap-2 px-4 py-2 rounded-xl font-semibold shadow-sm border border-gray-200 hover:bg-gray-900 hover:text-white transition"
            @click="viewMode = 'table'"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            Tabla
          </button>
          <button @click="openCreate" class="bg-black text-white px-5 py-2 rounded-lg flex items-center gap-2 shadow hover:bg-gray-900 transition ml-2">
            <Plus class="w-5 h-5" />
            Nueva Subasta
          </button>
        </div>
      </div>
      <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm">
        <div v-if="auctions.length === 0" class="text-center text-muted-foreground py-12">
          <div class="text-4xl mb-4">🏷️</div>
          <h3 class="text-lg font-semibold mb-2">No hay subastas registradas</h3>
          <p class="text-sm">Crea tu primera subasta para comenzar</p>
        </div>
        <!-- Vista de Tarjetas -->
        <div v-else-if="viewMode === 'cards'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <div
            v-for="auction in auctions"
            :key="auction.id"
            class="rounded-2xl border border-gray-100 bg-white shadow-md hover:shadow-lg transition overflow-hidden flex flex-col"
          >
            <!-- Imagen del producto -->
            <div class="relative h-44 bg-gray-100 overflow-hidden rounded-t-2xl flex items-center justify-center">
              <img 
                v-if="auction.product?.image_url"
                :src="getImageUrl(auction.product.image_url)"
                :alt="auction.product.name"
                class="w-full h-full object-cover object-center transition-transform hover:scale-105"
                @error="$event.target.style.display = 'none'"
              />
              <div 
                v-else
                class="w-full h-full flex items-center justify-center bg-gray-200 rounded-t-2xl"
              >
                <ImageIcon class="w-12 h-12 text-gray-400" />
              </div>
              <!-- Badge de estado -->
              <div class="absolute top-3 right-3">
                <span 
                  :class="['px-3 py-1 rounded-full text-xs font-semibold shadow', getStatusColor(auction.status)]"
                >
                  {{ auction.status === 'active' ? 'Activo' : auction.status === 'finished' ? 'Finalizado' : 'Pendiente' }}
                </span>
              </div>
            </div>
            <!-- Información de la subasta -->
            <div class="flex-1 flex flex-col p-4 gap-2">
              <h3 class="font-bold text-lg text-gray-900 mb-1 truncate">
                {{ auction.product?.name || 'Sin producto' }}
              </h3>
              <div class="text-gray-500 text-sm mb-2 truncate" v-if="auction.product?.description">
                {{ auction.product.description }}
              </div>
              <div class="space-y-1 text-sm mb-2">
                <div class="flex justify-between">
                  <span class="text-gray-400">Inicio:</span>
                  <span class="font-medium text-gray-700">{{ formatDate(auction.start_date) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-400">Cierre:</span>
                  <span class="font-medium text-gray-700">{{ formatDate(auction.end_date) }}</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-gray-400">Puja más alta:</span>
                  <span class="font-bold text-green-600 text-base">{{ formatCurrency(auction.highest_bid) }}</span>
                </div>
              </div>
              <div class="flex gap-2 mt-auto pt-2">
                <button
                  @click="openEdit(auction)"
                  class="flex-1 bg-blue-50 text-blue-700 hover:bg-blue-100 px-3 py-2 rounded-lg text-sm font-semibold text-center transition border border-blue-100"
                >
                  <Edit class="w-4 h-4 inline mr-1 align-text-bottom" />
                  Editar
                </button>
                <button 
                  @click="confirmDelete(auction.id)"
                  class="flex-1 bg-red-50 text-red-600 hover:bg-red-100 px-3 py-2 rounded-lg text-sm font-semibold transition border border-red-100"
                >
                  <Trash class="w-4 h-4 inline mr-1 align-text-bottom" />
                  Eliminar
                </button>
              </div>
            </div>
          </div>
        </div>
        <!-- Vista de Tabla -->
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Imagen</th>
                <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Producto</th>
                <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Inicio</th>
                <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Cierre</th>
                <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Puja más alta</th>
                <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Estado</th>
                <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase">Acciones</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
              <tr v-for="auction in auctions" :key="auction.id" class="hover:bg-gray-50">
                <td class="px-4 py-2">
                  <img v-if="auction.product?.image_url" :src="getImageUrl(auction.product.image_url)" :alt="auction.product.name" class="w-16 h-16 object-cover rounded-lg border" />
                  <div v-else class="w-16 h-16 flex items-center justify-center bg-gray-200 rounded-lg">
                    <ImageIcon class="w-8 h-8 text-gray-400" />
                  </div>
                </td>
                <td class="px-4 py-2 font-semibold text-gray-900">
                  {{ auction.product?.name || 'Sin producto' }}
                  <div class="text-xs text-gray-500 truncate" v-if="auction.product?.description">{{ auction.product.description }}</div>
                </td>
                <td class="px-4 py-2 text-gray-700">{{ formatDate(auction.start_date) }}</td>
                <td class="px-4 py-2 text-gray-700">{{ formatDate(auction.end_date) }}</td>
                <td class="px-4 py-2 font-bold text-green-600">{{ formatCurrency(auction.highest_bid) }}</td>
                <td class="px-4 py-2">
                  <span :class="['px-2 py-1 rounded-full text-xs font-semibold', getStatusColor(auction.status)]">
                    {{ auction.status === 'active' ? 'Activo' : auction.status === 'finished' ? 'Finalizado' : 'Pendiente' }}
                  </span>
                </td>
                <td class="px-4 py-2 text-center">
                  <button @click="openEdit(auction)" class="inline-flex items-center bg-blue-50 text-blue-700 hover:bg-blue-100 px-3 py-1 rounded-lg text-xs font-semibold border border-blue-100 mr-2">
                    <Edit class="w-4 h-4 inline mr-1 align-text-bottom" />Editar
                  </button>
                  <button @click="confirmDelete(auction.id)" class="inline-flex items-center bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1 rounded-lg text-xs font-semibold border border-red-100">
                    <Trash class="w-4 h-4 inline mr-1 align-text-bottom" />Eliminar
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AppLayout>

  <!-- Modal para crear/editar subasta -->
  <div
    v-if="showModal"
    class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/30 backdrop-blur-md"
  >
    <div class="bg-white dark:bg-background rounded-2xl shadow-lg w-full max-w-md p-6 relative">
      <h2 class="text-xl font-bold mb-4">
        {{ isEdit ? 'Editar Subasta' : 'Nueva Subasta' }}
      </h2>
      
      <form @submit.prevent="saveAuction" class="space-y-4">
        <div>
          <label class="block text-sm font-medium mb-1">Producto</label>
          <select
            v-model="form.product_id"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            required
          >
            <option value="">Selecciona un producto</option>
            <option v-for="product in products" :key="product.id" :value="product.id">
              {{ product.name }}
            </option>
          </select>
        </div>
        
        <div>
          <label class="block text-sm font-medium mb-1">Fecha de inicio</label>
          <input
            v-model="form.start_date"
            type="datetime-local"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            required
          />
        </div>
        
        <div>
          <label class="block text-sm font-medium mb-1">Fecha de cierre</label>
          <input
            v-model="form.end_date"
            type="datetime-local"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            required
          />
        </div>
        
        <div>
          <label class="block text-sm font-medium mb-1">Puja inicial</label>
          <input
            v-model.number="form.highest_bid"
            type="number"
            min="0"
            step="0.01"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="0.00"
          />
        </div>
        
        <div>
          <label class="block text-sm font-medium mb-1">Estado</label>
          <select
            v-model="form.status"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="active">Activa</option>
            <option value="pending">Pendiente</option>
            <option value="finished">Finalizada</option>
          </select>
        </div>
        
        <div class="flex justify-end gap-2 mt-6">
          <button
            type="button"
            class="px-4 py-2 text-gray-600 hover:text-gray-800 transition"
            @click="showModal = false"
          >
            Cancelar
          </button>
          <button
            type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition"
          >
            {{ isEdit ? 'Actualizar' : 'Crear' }}
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal de confirmación de eliminación -->
  <div
    v-if="showDeleteModal"
    class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/30 backdrop-blur-md"
  >
    <div class="bg-white dark:bg-background rounded-2xl shadow-lg w-full max-w-sm p-6 relative">
      <div class="text-center">
        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
          <Trash class="h-6 w-6 text-red-600" />
        </div>
        <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4">
          Eliminar Subasta
        </h3>
        <div class="mt-2 px-7 py-3">
          <p class="text-sm text-gray-500">
            ¿Estás seguro de que quieres eliminar esta subasta? Esta acción no se puede deshacer.
          </p>
        </div>
        <div class="flex justify-center gap-2 mt-4">
          <button
            type="button"
            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition"
            @click="showDeleteModal = false"
          >
            Cancelar
          </button>
          <button
            type="button"
            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition"
            @click="deleteAuction"
            :disabled="isDeleting"
          >
            <span v-if="isDeleting">Eliminando...</span>
            <span v-else>Eliminar</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
@media (max-width: 640px) {
  h1 {
    font-size: 1.25rem;
  }
}
</style>

