<script setup lang="ts">
import { ref, watch, nextTick, onBeforeUnmount } from 'vue'

interface Props {
  show?: boolean
  title?: string
}
const props = withDefaults(defineProps<Props>(), { show: false, title: '' })
const emit = defineEmits<{ close: [] }>()
const dialog = ref<HTMLDialogElement | null>(null)

watch(() => props.show, async (visible: boolean) => {
  await nextTick()
  const element = dialog.value
  if (!element) return
  if (visible && !element.open) element.showModal()
  else if (!visible && element.open) element.close()
}, { immediate: true })

onBeforeUnmount(() => {
  if (dialog.value?.open) dialog.value.close()
})
</script>

<template>
  <dialog
    ref="dialog"
    class="border-0 rounded-3 p-0 shadow"
    style="width:min(500px, calc(100% - 2rem))"
    @close="emit('close')"
  >
    <div class="modal-header p-3 border-bottom">
      <h2 class="modal-title h5">{{ title }}</h2>
      <button class="btn-close" aria-label="Close" @click="emit('close')"></button>
    </div>
    <div class="p-3"><slot /></div>
    <div v-if="$slots.footer" class="d-flex justify-content-end gap-2 p-3 border-top"><slot name="footer" /></div>
  </dialog>
</template>
