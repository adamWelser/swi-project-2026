<script setup>
import { ref, onMounted } from 'vue'
import api from '@/axios'

const pendingUsers = ref([])
const loading = ref(true)
const busyId = ref(null)

async function fetchPending() {
  loading.value = true
  try {
    const res = await api.get('/api/v1/user/admin/pending-users')
    pendingUsers.value = res.data
  } catch (error) {
    console.error('Chyba při načítání čekajících uživatelů:', error)
  } finally {
    loading.value = false
  }
}

async function approve(userId) {
  busyId.value = userId
  try {
    await api.post(`/api/v1/auth/admin/${userId}/approve`, { status: 'ACTIVE' })
    fetchPending()
  } catch (error) {
    console.error('Chyba při schvalování uživatele:', error)
  } finally {
    busyId.value = null
  }
}

onMounted(fetchPending)
</script>

<template>
  <div>
    <header class="admin-page-header">
      <div>
        <h2>Čekající registrace</h2>
        <div class="subtitle">Uživatelé čekající na schválení.</div>
      </div>
      <span class="badge bg-warning fs-6">{{ pendingUsers.length }}</span>
    </header>

    <div v-if="loading" class="text-center text-muted py-5">
      <div class="spinner-border text-secondary mb-2"></div>
      <div>Načítám…</div>
    </div>

    <div v-else-if="!pendingUsers.length" class="empty-state">
      <i class="bi bi-check2-circle"></i>
      Žádné čekající žádosti.
    </div>

    <div v-else class="data-list">
      <div class="data-row" v-for="user in pendingUsers" :key="user.uid">
        <div class="d-flex align-items-center gap-3 flex-grow-1 min-w-0">
          <div class="avatar">{{ (user.name || '?').charAt(0).toUpperCase() }}</div>
          <div class="min-w-0">
            <div class="primary">{{ user.name }}</div>
            <div class="secondary text-truncate">{{ user.email }}</div>
          </div>
        </div>
        <button
          class="btn btn-sm btn-success"
          :disabled="busyId === user.uid"
          @click="approve(user.uid)"
        >
          <span v-if="busyId === user.uid" class="spinner-border spinner-border-sm me-1"></span>
          <i v-else class="bi bi-check-lg me-1"></i>
          Schválit
        </button>
      </div>
    </div>
  </div>
</template>

<style scoped>
.min-w-0 { min-width: 0; }
.avatar {
  width: 44px; height: 44px; border-radius: 50%;
  background: linear-gradient(135deg, var(--color-accent), var(--color-accent-hover));
  color: #fff; display: flex; align-items: center; justify-content: center;
  font-weight: 600; font-size: 1.1rem; flex-shrink: 0;
}
</style>
