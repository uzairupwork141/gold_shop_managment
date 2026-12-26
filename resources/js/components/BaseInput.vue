<script setup>
import { useId } from 'vue'
defineOptions({ inheritAttrs: false })
defineProps({ label: String, error: String })
const model = defineModel()
const id = useId()
</script>

<template>
  <div class="mb-3">
    <label :for="id" class="form-label">{{ label }}</label>
    <input :id="id" v-model="model" v-bind="$attrs" class="form-control" :class="{ 'is-invalid': error }" />
    <div v-if="error" class="invalid-feedback">{{ error }}</div>
  </div>
</template>
