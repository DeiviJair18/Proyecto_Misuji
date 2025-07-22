<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import ProductForm from './ProductForm.vue'

defineProps({
  product: Object,
  categories: Array,
  tags: Array,
  stateOptions: Object,
})
</script>

<template>
  <AppLayout>
    <div class="p-4 md:p-6 max-w-4xl mx-auto bg-white rounded-xl shadow-lg border">
      <ProductForm
        :product="product"
        :categories="categories"
        :tags="tags"
        :stateOptions="stateOptions"
        @updated="$inertia.visit(route('productos.index'))"
        @close="$inertia.visit(route('productos.index'))"
      />
    </div>
  </AppLayout>
</template>
