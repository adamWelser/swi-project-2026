<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter, RouterLink } from 'vue-router'
import api from '@/axios'

const route = useRoute()
const router = useRouter()
const id = route.params.id

const name = ref('')
const description = ref('')
const file = ref(null)
const previewUrl = ref('')

const loading = ref(true)
const saving = ref(false)
const error = ref('')

onMounted(async () => {
  try {
    const res = await api.get(`/api/v1/items/${id}`)
    name.value = res.data.name
    description.value = res.data.description
  } catch (err) {
    error.value = 'Nepodařilo se načíst položku.'
  } finally {
    loading.value = false
  }
})

function handleFileChange(e) {
  const selected = e.target.files?.[0] || null
  file.value = selected
  previewUrl.value = selected ? URL.createObjectURL(selected) : ''
}

async function updateItem() {
  error.value = ''
  const formData = new FormData()
  formData.append('_method', 'PUT')
  formData.append('name', name.value)
  formData.append('description', description.value)
  if (file.value) formData.append('file', file.value)

  saving.value = true
  try {
    await api.post(`/api/v1/items/admin/${id}`, formData)
    router.push('/admin/items')
  } catch (err) {
    console.error('Chyba při aktualizaci položky:', err)
    error.value = err.response?.data?.message || 'Uložení se nezdařilo.'
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div>
    <header class="admin-page-header">
      <div>
        <h2>Upravit dílo</h2>
        <div class="subtitle">{{ name || '—' }}</div>
      </div>
      <RouterLink to="/admin/items" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> Zpět
      </RouterLink>
    </header>

    <div v-if="loading" class="text-center text-muted py-5">
      <div class="spinner-border text-secondary mb-2"></div>
      <div>Načítám…</div>
    </div>

    <form v-else @submit.prevent="updateItem" class="form-card">
      <div class="mb-3">
        <label class="form-label">Název</label>
        <input v-model="name" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Popis</label>
        <textarea v-model="description" class="form-control" rows="4" required></textarea>
      </div>

      <div class="mb-4">
        <label class="form-label">Změnit soubor (volitelně)</label>
        <input type="file" class="form-control" accept="image/*" @change="handleFileChange" />
        <div class="form-text">Pokud nevyberete soubor, obrázek zůstane stejný.</div>

        <div v-if="previewUrl" class="mt-3 preview">
          <img :src="previewUrl" alt="Náhled nového souboru" />
        </div>
      </div>

      <p v-if="error" class="text-danger small mb-3">
        <i class="bi bi-exclamation-circle me-1"></i>{{ error }}
      </p>

      <div class="d-flex justify-content-end gap-2">
        <RouterLink to="/admin/items" class="btn btn-secondary">Zrušit</RouterLink>
        <button class="btn btn-warning" :disabled="saving">
          <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
          Uložit změny
        </button>
      </div>
    </form>
  </div>
</template>

<style scoped>
.preview {
  border-radius: var(--radius);
  overflow: hidden;
  border: 1px solid var(--color-border);
  max-width: 400px;
}
.preview img { width: 100%; height: auto; display: block; }
</style>
