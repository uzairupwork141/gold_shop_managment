<script setup lang="ts">
import type { ButtonHTMLAttributes } from 'vue'

type ButtonVariant = 'primary' | 'secondary' | 'success' | 'danger' | 'warning' | 'info' | 'light' | 'dark' | 'outline-primary' | 'outline-secondary' | 'outline-danger'
type ButtonType = NonNullable<ButtonHTMLAttributes['type']>
interface Props {
  variant?: ButtonVariant
  type?: ButtonType
  loading?: boolean
  disabled?: boolean
}
withDefaults(defineProps<Props>(), {
  variant: 'primary',
  type: 'button',
  loading: false,
  disabled: false,
})
</script>

<template>
  <button :type="type" :class="['btn', `btn-${variant}`]" :disabled="disabled || loading">
    <span v-if="loading" class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>
    <slot />
  </button>
</template>
