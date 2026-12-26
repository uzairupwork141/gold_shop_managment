<script setup>
defineProps({ columns: Array, rows: Array })
</script>

<template>
  <div class="table-responsive">
    <table class="table table-hover table-stack align-middle mb-0">
      <thead><tr><th v-for="c in columns" :key="c.key">{{ c.label }}</th></tr></thead>
      <tbody>
        <tr v-for="row in rows" :key="row.id">
          <td v-for="c in columns" :key="c.key" :data-label="c.label">
            <slot :name="c.key" :row="row">{{ row[c.key] }}</slot>
          </td>
        </tr>
        <tr v-if="!rows.length"><td :colspan="columns.length" class="text-secondary">No records yet.</td></tr>
      </tbody>
    </table>
  </div>
</template>
