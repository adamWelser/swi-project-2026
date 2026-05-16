<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter, RouterLink } from 'vue-router'
import api from '@/axios'

const route = useRoute()
const router = useRouter()
const userId = route.params.id

const name = ref('')
const email = ref('')
const status = ref('')
const loaded = ref(false)
const saving = ref(false)
const error = ref('')

async function fetchUser() {
  try {
    const res = await api.get(`/api/v1/user/admin/${userId}`)
    name.value = res.data.name
    email.value = res.data.email
    status.value = res.data.status
  } catch (err) {
    error.value = 'Nepodařilo se načíst uživatele.'
    console.error(err)
  } finally {
    loaded.value = true
  }
}

async function updateUser() {
  saving.value = true
  error.value = ''
  try {
    await api.put(`/api/v1/user/admin/${userId}`, null, {
      params: { name: name.value, email: email.value, status: status.value }
    })
    router.push('/admin/users')
  } catch (err) {
    error.value = err.response?.data?.message || 'Uložení se nezdařilo.'
    console.error(err)
  } finally {
    saving.value = false
  }
}

onMounted(fetchUser)
</script>

<template>
  <div v-if="loaded">
    <header class="admin-page-header">
      <div>
        <h2>Upravit uživatele</h2>
        <div class="subtitle">{{ email }}</div>
      </div>
      <RouterLink to="/admin/users" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> Zpět
      </RouterLink>
    </header>

    <form @submit.prevent="updateUser" class="form-card">
      <div class="mb-3">
        <label class="form-label">Jméno</label>
        <input v-model="name" type="text" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input v-model="email" type="email" class="form-control" required />
      </div>

      <div class="mb-4">
        <label class="form-label">Stav uživatele</label>
        <select v-model="status" class="form-select" required>
          <option value="PENDING">Čekající</option>
          <option value="ACTIVE">Aktivní</option>
          <option value="REJECTED">Zamítnutý</option>
        </select>
      </div>

      <p v-if="error" class="text-danger small mb-3">
        <i class="bi bi-exclamation-circle me-1"></i>{{ error }}
      </p>

      <div class="d-flex justify-content-end gap-2">
        <RouterLink to="/admin/users" class="btn btn-secondary">Zrušit</RouterLink>
        <button type="submit" class="btn btn-warning" :disabled="saving">
          <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
          Uložit změny
        </button>
      </div>
    </form>
  </div>

  <div v-else class="text-center text-muted py-5">
    <div class="spinner-border text-secondary mb-2"></div>
    <div>Načítám…</div>
  </div>
</template>
