<script setup lang="ts">
export interface DataTableColumn {
  key: string
  label: string
}
export type DataTableRow = Record<string, unknown> & { id: string | number }

interface Props {
  columns: DataTableColumn[]
  rows: DataTableRow[]
}
defineProps<Props>()
</script>

<template>
  <div class="table-responsive">
    <table class="table table-hover table-stack align-middle mb-0">
      <thead>
        <tr><th v-for="column in columns" :key="column.key">{{ column.label }}</th></tr>
      </thead>
      <tbody>
        <tr v-for="row in rows" :key="row.id">
          <td v-for="column in columns" :key="column.key" :data-label="column.label">
            <slot :name="column.key" :row="row">{{ row[column.key] }}</slot>
          </td>
        </tr>
        <tr v-if="!rows.length">
          <td :colspan="columns.length" class="text-secondary">No records yet.</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
