<script setup>
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import api from '@/axios'

const users = ref([])
const loading = ref(true)

async function fetchUsers() {
  loading.value = true
  try {
    const res = await api.get('/api/v1/user/admin')
    users.value = res.data
  } catch (error) {
    console.error('Chyba při načítání uživatelů:', error)
  } finally {
    loading.value = false
  }
}

async function remove(userId) {
  if (!confirm('Opravdu chcete smazat tohoto uživatele?')) return
  try {
    await api.delete(`/api/v1/user/admin/${userId}`)
    fetchUsers()
  } catch (error) {
    console.error('Chyba při mazání uživatele:', error)
  }
}

function statusBadge(status) {
  switch (status) {
    case 'ACTIVE':   return { cls: 'bg-success', label: 'Aktivní' }
    case 'PENDING':  return { cls: 'bg-warning', label: 'Čekající' }
    case 'REJECTED': return { cls: 'bg-secondary', label: 'Zamítnutý' }
    default:         return { cls: 'bg-secondary', label: status }
  }
}

function roleBadge(role) {
  if (role === 'ADMIN') return { cls: 'bg-dark', label: 'Admin' }
  return null
}

onMounted(fetchUsers)
</script>

<template>
  <div>
    <header class="admin-page-header">
      <div>
        <h2>Uživatelé</h2>
        <div class="subtitle">Všichni registrovaní uživatelé.</div>
      </div>
      <RouterLink to="/admin/users/pending" class="btn btn-outline-gold">
        <i class="bi bi-person-check me-1"></i> Čekající registrace
      </RouterLink>
    </header>

    <div v-if="loading" class="text-center text-muted py-5">
      <div class="spinner-border text-secondary mb-2"></div>
      <div>Načítám…</div>
    </div>

    <div v-else-if="!users.length" class="empty-state">
      <i class="bi bi-people"></i>
      Žádní uživatelé.
    </div>

    <div v-else class="data-list">
      <div class="data-row" v-for="u in users" :key="u.uid">
        <div class="d-flex align-items-center gap-3 flex-grow-1 min-w-0">
          <div class="avatar">{{ (u.name || '?').charAt(0).toUpperCase() }}</div>
          <div class="min-w-0">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <span class="primary">{{ u.name }}</span>
              <span v-if="roleBadge(u.role)" class="badge" :class="roleBadge(u.role).cls">
                {{ roleBadge(u.role).label }}
              </span>
              <span class="badge" :class="statusBadge(u.status).cls">
                {{ statusBadge(u.status).label }}
              </span>
            </div>
            <div class="secondary text-truncate">{{ u.email }}</div>
          </div>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
          <RouterLink :to="`/admin/users/edit/${u.uid}`" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil"></i><span class="d-none d-md-inline ms-1">Upravit</span>
          </RouterLink>
          <button class="btn btn-sm btn-outline-danger" @click="remove(u.uid)">
            <i class="bi bi-trash"></i><span class="d-none d-md-inline ms-1">Smazat</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.min-w-0 { min-width: 0; }

.avatar {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--color-accent), var(--color-accent-hover));
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  font-size: 1.1rem;
  flex-shrink: 0;
}
</style>
