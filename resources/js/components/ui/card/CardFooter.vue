<script setup lang="ts">
import type { HTMLAttributes } from 'vue'
import { cn } from 'cn'

const props = defineProps<{
  class?: HTMLAttributes['class']
}>()
</script>

<template>
  <div
    data-slot="card-footer"
    :class="cn('rounded-b-lg px-2 py-1 mt-1', props.class)"
  >
    <slot />
  </div>
</template>
