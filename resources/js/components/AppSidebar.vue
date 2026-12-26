<script setup>
defineProps({ menu: Array, open: Boolean })
defineEmits(['close'])
const path = window.location.pathname
</script>

<template>
  <aside class="app-sidebar p-3" :class="{ open }" @keydown.esc="$emit('close')">
    <button class="btn-close d-lg-none mb-3" aria-label="Close menu" @click="$emit('close')"></button>
    <nav class="nav flex-column gap-1">
      <a v-for="item in menu" :key="item.href" :href="item.href" class="nav-link"
         :class="{ active: path === item.href }" @click="$emit('close')">
        <i :class="['bi', item.icon, 'me-2']"></i>{{ item.label }}
      </a>
    </nav>
  </aside>
</template>
