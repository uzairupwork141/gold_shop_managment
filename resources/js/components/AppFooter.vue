<script setup lang="ts">
interface Props {
  appName?: string
}
withDefaults(defineProps<Props>(), { appName: 'Gold Shop Management' })
const year: number = new Date().getFullYear()
</script>

<template>
  <footer class="bg-white border-top py-3 px-3 small text-secondary d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
    <span>© {{ year }} {{ appName }}</span>
    <span class="d-flex gap-3">
      <a class="link-secondary" href="/privacy">Privacy</a>
      <a class="link-secondary" href="/terms">Terms</a>
    </span>
  </footer>
</template>
