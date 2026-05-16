<script setup>
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import api from '@/axios'

const items = ref([])
const loading = ref(true)

async function fetchItems() {
  loading.value = true
  try {
    const res = await api.get('/api/v1/items')
    items.value = res.data
  } catch (error) {
    console.error('Chyba při načítání obrázků:', error)
  } finally {
    loading.value = false
  }
}

async function remove(id) {
  if (!confirm('Opravdu chcete smazat toto dílo?')) return
  try {
    await api.delete(`/api/v1/items/admin/${id}`)
    fetchItems()
  } catch (error) {
    console.error('Chyba při mazání obrázku:', error)
  }
}

function formatSize(bytes) {
  if (!bytes && bytes !== 0) return '—'
  return (bytes / 1024).toFixed(1) + ' KB'
}

onMounted(fetchItems)
</script>

<template>
  <div>
    <header class="admin-page-header">
      <div>
        <h2>Seznam děl</h2>
        <div class="subtitle">Spravujte umělecká díla v galerii.</div>
      </div>
      <RouterLink to="/admin/items/add" class="btn btn-warning">
        <i class="bi bi-plus-lg me-1"></i> Přidat dílo
      </RouterLink>
    </header>

    <div v-if="loading" class="text-center text-muted py-5">
      <div class="spinner-border text-secondary mb-2"></div>
      <div>Načítám…</div>
    </div>

    <div v-else-if="!items.length" class="empty-state">
      <i class="bi bi-images"></i>
      Žádná díla k zobrazení.
    </div>

    <div v-else class="data-list">
      <div class="data-row" v-for="item in items" :key="item.uid">
        <div class="d-flex align-items-center gap-3 flex-grow-1 min-w-0">
          <div class="thumb d-flex align-items-center justify-content-center text-muted">
            <i class="bi bi-image"></i>
          </div>
          <div class="min-w-0">
            <div class="primary text-truncate">{{ item.name }}</div>
            <div class="secondary text-truncate">{{ item.description }}</div>
            <div class="secondary mt-1">
              <span class="badge bg-secondary me-1">{{ item.contentType }}</span>
              {{ formatSize(item.fileSize) }}
            </div>
          </div>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
          <RouterLink :to="`/admin/item/edit/${item.uid}`" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil"></i><span class="d-none d-md-inline ms-1">Upravit</span>
          </RouterLink>
          <button class="btn btn-sm btn-outline-danger" @click="remove(item.uid)">
            <i class="bi bi-trash"></i><span class="d-none d-md-inline ms-1">Smazat</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.min-w-0 { min-width: 0; }
</style>
