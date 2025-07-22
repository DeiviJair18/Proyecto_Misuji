<script setup lang="ts">
import { computed, type HTMLAttributes } from 'vue'
import { SelectValue, type SelectValueProps } from 'radix-vue'
import { cn } from '@/lib/utils'

const props = defineProps<SelectValueProps & { class?: HTMLAttributes['class'] }>()

const delegatedProps = computed(() => {
  const { class: _, ...delegated } = props

  return delegated
})
</script>

<template>
  <SelectValue
    v-bind="delegatedProps"
    :class="cn('h-4 w-4', props.class)"
  />
</template> 