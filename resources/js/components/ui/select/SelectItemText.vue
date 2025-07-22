<script setup lang="ts">
import { type HTMLAttributes, computed } from 'vue'
import { SelectItemText, type SelectItemTextProps } from 'radix-vue'
import { cn } from '@/lib/utils'

const props = defineProps<SelectItemTextProps & { class?: HTMLAttributes['class'] }>()

const delegatedProps = computed(() => {
  const { class: _, ...delegated } = props

  return delegated
})
</script>

<template>
  <SelectItemText v-bind="delegatedProps" :class="cn('truncate', props.class)" />
</template> 