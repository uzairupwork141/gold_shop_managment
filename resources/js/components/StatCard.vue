<script setup lang="ts">
interface Props {
  label: string
  value: string | number
  icon: string
}
defineProps<Props>()
</script>

<template>
  <div class="card h-100">
    <div class="card-body d-flex align-items-center gap-3">
      <i :class="['bi', icon, 'fs-2 text-primary']"></i>
      <div>
        <div class="text-secondary small">{{ label }}</div>
        <div class="fs-4 fw-semibold">{{ value }}</div>
      </div>
    </div>
  </div>
</template>
