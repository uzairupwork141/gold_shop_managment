<script setup lang="ts">
interface Props {
  title: string
  subtitle?: string
}
defineProps<Props>()
</script>

<template>
  <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
      <h1 class="h3 mb-0">{{ title }}</h1>
      <p v-if="subtitle" class="text-secondary mb-0">{{ subtitle }}</p>
    </div>
    <div class="d-flex gap-2"><slot /></div>
  </div>
</template>
