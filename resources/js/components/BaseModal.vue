<script setup>
import { ref, watch } from 'vue'
const props = defineProps({ show: Boolean, title: String })
const emit = defineEmits(['close'])
const dialog = ref(null)
watch(() => props.show, v => v ? dialog.value.showModal() : dialog.value.close())
</script>

<template>
  <dialog ref="dialog" class="border-0 rounded-3 p-0 shadow" style="width:min(500px, calc(100% - 2rem))" @close="emit('close')">
    <div class="modal-header p-3 border-bottom">
      <h2 class="modal-title h5">{{ title }}</h2>
      <button class="btn-close" aria-label="Close" @click="emit('close')"></button>
    </div>
    <div class="p-3"><slot /></div>
    <div v-if="$slots.footer" class="d-flex justify-content-end gap-2 p-3 border-top"><slot name="footer" /></div>
  </dialog>
</template>
