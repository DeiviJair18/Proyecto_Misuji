<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import ProductForm from './ProductForm.vue'

defineProps({
  stateOptions: Object,
  categories: Array,
  tags: Array,
})
</script>

<template>
  <AppLayout>
    <ProductForm :stateOptions="stateOptions" :categories="categories" :tags="tags" />
  </AppLayout>
</template> 