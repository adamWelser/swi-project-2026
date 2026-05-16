<script setup>
import { ref } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import api from '@/axios'

const router = useRouter()

const name = ref('')
const description = ref('')
const file = ref(null)
const previewUrl = ref('')
const saving = ref(false)
const error = ref('')

function handleFileChange(e) {
  const selected = e.target.files[0]
  if (selected) {
    file.value = selected
    previewUrl.value = URL.createObjectURL(selected)
  }
}

async function submit() {
  error.value = ''
  if (!file.value) {
    error.value = 'Vyberte prosím obrazový soubor.'
    return
  }

  const formData = new FormData()
  formData.append('name', name.value)
  formData.append('description', description.value)
  formData.append('file', file.value)

  saving.value = true
  try {
    await api.post('/api/v1/items/admin', formData)
    router.push('/admin/items')
  } catch (err) {
    console.error('Chyba při nahrávání:', err)
    error.value = err.response?.data?.message || 'Nahrání se nezdařilo.'
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div>
    <header class="admin-page-header">
      <div>
        <h2>Přidat dílo</h2>
        <div class="subtitle">Nahrajte nový obrázek do galerie.</div>
      </div>
      <RouterLink to="/admin/items" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> Zpět
      </RouterLink>
    </header>

    <form @submit.prevent="submit" class="form-card">
      <div class="mb-3">
        <label class="form-label">Název</label>
        <input v-model="name" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Popis</label>
        <textarea v-model="description" class="form-control" rows="4" required></textarea>
      </div>

      <div class="mb-4">
        <label class="form-label">Soubor obrázku</label>
        <input type="file" class="form-control" accept="image/*" @change="handleFileChange" required />
        <div class="form-text">Maximální velikost 16&nbsp;MB.</div>

        <div v-if="previewUrl" class="mt-3 preview">
          <img :src="previewUrl" alt="Náhled" />
        </div>
      </div>

      <p v-if="error" class="text-danger small mb-3">
        <i class="bi bi-exclamation-circle me-1"></i>{{ error }}
      </p>

      <div class="d-flex justify-content-end gap-2">
        <RouterLink to="/admin/items" class="btn btn-secondary">Zrušit</RouterLink>
        <button class="btn btn-warning" :disabled="saving">
          <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
          <i v-else class="bi bi-cloud-upload me-1"></i>
          Nahrát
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
.preview img {
  width: 100%;
  height: auto;
  display: block;
}
</style>
