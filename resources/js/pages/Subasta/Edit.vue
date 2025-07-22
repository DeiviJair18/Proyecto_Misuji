<script setup>
import { useForm, Link } from '@inertiajs/vue3'
defineProps({ auction: Object, products: Array })
const form = useForm({
  product_id: auction.product_id,
  start_date: auction.start_date,
  end_date: auction.end_date,
  highest_bid: auction.highest_bid,
  status: auction.status,
})
function submit() {
  form.put(route('admin.auctions.update', auction.id))
}
</script>
<template>
  <div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Editar Subasta</h2>
    <form @submit.prevent="submit" class="space-y-4">
      <div>
        <label>Producto</label>
        <select v-model="form.product_id" class="w-full border rounded p-2">
          <option value="">Selecciona un producto</option>
          <option v-for="p in products" :key="p.id" :value="p.id">{{ p.name }}</option>
        </select>
      </div>
      <div>
        <label>Fecha inicio</label>
        <input v-model="form.start_date" type="datetime-local" class="w-full border rounded p-2" />
      </div>
      <div>
        <label>Fecha cierre</label>
        <input v-model="form.end_date" type="datetime-local" class="w-full border rounded p-2" />
      </div>
      <div>
        <label>Puja inicial</label>
        <input v-model="form.highest_bid" type="number" min="0" class="w-full border rounded p-2" />
      </div>
      <div>
        <label>Estado</label>
        <select v-model="form.status" class="w-full border rounded p-2">
          <option value="active">Activa</option>
          <option value="finalizada">Finalizada</option>
        </select>
      </div>
      <div class="flex gap-2 justify-end">
        <Link :href="route('admin.auctions.index')" class="px-4 py-2 bg-gray-200 rounded">Cancelar</Link>
        <button type="submit" class="px-4 py-2 bg-black text-white rounded">Actualizar</button>
      </div>
    </form>
  </div>
</template> 