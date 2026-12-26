<script setup lang="ts">
import AppHeader from './AppHeader.vue'
import AppSidebar from './AppSidebar.vue'
import AppFooter from './AppFooter.vue'

interface Props {
  appName?: string
}
withDefaults(defineProps<Props>(), {
  appName: 'Gold Shop Management',
})

interface MenuItem {
  label: string
  href: string
  icon: string
}

const menu: MenuItem[] = [
  { label: 'Dashboard', href: '/', icon: 'bi-speedometer2' },
  { label: 'Products', href: '/products', icon: 'bi-gem' },
  { label: 'Category', href: '/category', icon: 'bi-tags' },
  { label: 'Sales', href: '/sales', icon: 'bi-cart' },
  { label: 'Customers', href: '/customers', icon: 'bi-people' },
  { label: 'Settings', href: '/settings', icon: 'bi-gear' },
]
</script>

<template>
  <div class="d-flex flex-column min-vh-100">
    <AppHeader :app-name="appName" />
    <div class="d-flex flex-grow-1">
      <AppSidebar :menu="menu" />
      <main class="flex-grow-1 p-4"><slot /></main>
    </div>
    <AppFooter :app-name="appName" />
  </div>
</template>
