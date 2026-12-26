<script setup lang="ts">
interface Props {
  title?: string
}
defineProps<Props>()
</script>

<template>
  <div class="card h-100">
    <div v-if="title" class="card-header bg-white fw-semibold">{{ title }}</div>
    <div class="card-body"><slot /></div>
    <div v-if="$slots.footer" class="card-footer bg-white"><slot name="footer" /></div>
  </div>
</template>
