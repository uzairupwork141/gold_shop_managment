<script setup lang="ts">
type ToastVariant = 'primary' | 'secondary' | 'success' | 'danger' | 'warning' | 'info' | 'light' | 'dark'
interface Props {
  message?: string
  variant?: ToastVariant
}
withDefaults(defineProps<Props>(), { message: '', variant: 'success' })
const emit = defineEmits<{ close: [] }>()
</script>

<template>
  <div class="toast-container position-fixed bottom-0 end-0 p-3" aria-live="polite">
    <div v-if="message" class="toast show border-0" :class="`text-bg-${variant}`">
      <div class="d-flex">
        <div class="toast-body">{{ message }}</div>
        <button class="btn-close btn-close-white m-auto me-2" aria-label="Close" @click="emit('close')"></button>
      </div>
    </div>
  </div>
</template>
