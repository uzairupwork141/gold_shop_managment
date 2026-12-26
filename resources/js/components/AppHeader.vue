<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

interface Props {
  appName?: string
  userName?: string
}
withDefaults(defineProps<Props>(), {
  appName: 'Gold Shop Management',
  userName: 'Account',
})

const emit = defineEmits<{ toggle: [] }>()
const menuOpen = ref<boolean>(false)

const logout = (): void => {
  router.post('/logout')
}
</script>

<template>
  <header class="app-header navbar navbar-dark bg-primary sticky-top px-3 flex-nowrap">
    <button class="btn text-white d-lg-none me-2" aria-label="Toggle menu" @click="emit('toggle')">
      <i class="bi bi-list fs-4"></i>
    </button>
    <a class="navbar-brand fw-semibold me-auto text-truncate" href="/">{{ appName }}</a>
    <div class="dropdown">
      <button class="btn text-white" :aria-expanded="menuOpen" @click="menuOpen = !menuOpen">
        <i class="bi bi-person-circle fs-5"></i>
        <span class="d-none d-sm-inline ms-2">{{ userName }}</span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end end-0" :class="{ show: menuOpen }">
        <li><a class="dropdown-item" href="/profile">Profile</a></li>
        <li><button class="dropdown-item" @click="logout(); menuOpen = false">Log out</button></li>
      </ul>
    </div>
  </header>
</template>
