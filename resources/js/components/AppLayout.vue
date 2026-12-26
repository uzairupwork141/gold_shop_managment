<script setup>
import { ref } from 'vue'
import AppHeader from './AppHeader.vue'
import AppSidebar from './AppSidebar.vue'
import AppFooter from './AppFooter.vue'

defineProps({ appName: { type: String, default: 'My App' }, menu: { type: Array, default: () => [] } })
const open = ref(false)
</script>

<template>
  <div class="app-shell">
    <AppHeader :app-name="appName" @toggle="open = !open" />
    <div class="app-body">
      <AppSidebar :menu="menu" :open="open" @close="open = false" />
      <div v-if="open" class="app-backdrop d-lg-none" @click="open = false"></div>
      <main class="app-main p-3 p-md-4"><slot /></main>
    </div>
    <AppFooter :app-name="appName" />
  </div>
</template>
