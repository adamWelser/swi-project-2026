<script setup>
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const email = ref('')
const password = ref('')
const loading = ref(false)
const error = ref('')

async function handleLogin() {
  error.value = ''
  loading.value = true
  try {
    await auth.login({ email: email.value, password: password.value })
  } catch (err) {
    const status = err.response?.status
    const serverMsg = err.response?.data?.message
    if (status === 401)      error.value = 'Nesprávný email nebo heslo.'
    else if (status === 403) error.value = 'Účet zatím nebyl schválen administrátorem.'
    else if (status === 429) error.value = 'Příliš mnoho pokusů. Zkuste to prosím za chvíli.'
    else                     error.value = serverMsg || 'Přihlášení se nezdařilo.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <section class="auth-shell">
    <div class="auth-card">
      <h2>Přihlášení</h2>
      <p class="auth-sub">Vítejte zpět. Zadejte své údaje.</p>

      <form @submit.prevent="handleLogin" novalidate>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input v-model="email" type="email" class="form-control" autocomplete="email" required />
        </div>
        <div class="mb-4">
          <label class="form-label">Heslo</label>
          <input v-model="password" type="password" class="form-control" autocomplete="current-password" required />
        </div>

        <button class="btn btn-warning w-100 py-2" :disabled="loading">
          <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
          Přihlásit se
        </button>

        <p v-if="error" class="text-danger small mt-3 mb-0">
          <i class="bi bi-exclamation-circle me-1"></i>{{ error }}
        </p>
      </form>

      <div class="auth-footer">
        Nemáte účet?
        <RouterLink to="/register">Zaregistrujte se</RouterLink>
      </div>
    </div>
  </section>
</template>
