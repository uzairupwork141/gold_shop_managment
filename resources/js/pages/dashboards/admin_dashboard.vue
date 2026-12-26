<script setup>
import AppLayout from '../../components/AppLayout.vue'
import PageHeader from '../../components/PageHeader.vue'

const menu = [
  { label: 'Dashboard', href: '/', icon: 'bi-speedometer2' },
  { label: 'Products', href: '/products', icon: 'bi-gem' },
  { label: 'Sales', href: '/sales', icon: 'bi-cart' },
  { label: 'Customers', href: '/customers', icon: 'bi-people' },
  { label: 'Settings', href: '/settings', icon: 'bi-gear' }
]
</script>

<template>
  <AppLayout app-name="Gold Shop Management" :menu="menu">
    <PageHeader title="Dashboard" subtitle="Overview of your shop" />
  </AppLayout>
</template>