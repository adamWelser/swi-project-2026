<script setup>
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import api from '@/axios'

const name = ref('')
const email = ref('')
const password = ref('')
const loading = ref(false)
const error = ref('')
const success = ref('')

async function register() {
  error.value = ''
  success.value = ''
  loading.value = true
  try {
    const response = await api.post('/api/v1/auth/register', {
      name: name.value,
      email: email.value,
      password: password.value
    })
    success.value = response.data.message || 'Registrace byla úspěšná. Čekejte na schválení administrátorem.'
    name.value = ''
    email.value = ''
    password.value = ''
  } catch (err) {
    error.value = err.response?.data?.message || 'Registrace selhala. Zkontrolujte údaje.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <section class="auth-shell">
    <div class="auth-card">
      <h2>Registrace</h2>
      <p class="auth-sub">Vytvořte si účet. Po schválení získáte přístup k&nbsp;galerii.</p>

      <form @submit.prevent="register" novalidate>
        <div class="mb-3">
          <label class="form-label">Jméno</label>
          <input v-model="name" class="form-control" autocomplete="name" required />
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input v-model="email" type="email" class="form-control" autocomplete="email" required />
        </div>
        <div class="mb-4">
          <label class="form-label">Heslo</label>
          <input v-model="password" type="password" class="form-control" autocomplete="new-password" required />
        </div>

        <button class="btn btn-warning w-100 py-2" :disabled="loading">
          <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
          Odeslat registraci
        </button>

        <p v-if="error" class="text-danger small mt-3 mb-0">
          <i class="bi bi-exclamation-circle me-1"></i>{{ error }}
        </p>
        <p v-if="success" class="text-success small mt-3 mb-0">
          <i class="bi bi-check-circle me-1"></i>{{ success }}
        </p>
      </form>

      <div class="auth-footer">
        Už máte účet?
        <RouterLink to="/login">Přihlaste se</RouterLink>
      </div>
    </div>
  </section>
</template>
