<script setup>
defineProps({
  variant: { type: String, default: 'primary' },
  type: { type: String, default: 'button' },
  loading: Boolean,
  disabled: Boolean
})
</script>

<template>
  <button :type="type" :class="['btn', `btn-${variant}`]" :disabled="disabled || loading">
    <span v-if="loading" class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>
    <slot />
  </button>
</template>
