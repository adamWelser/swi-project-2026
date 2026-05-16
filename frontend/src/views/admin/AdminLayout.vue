<script setup>
import { RouterLink, RouterView } from 'vue-router'

const links = [
  { to: '/admin/items',         label: 'Seznam děl',          icon: 'bi-images' },
  { to: '/admin/items/add',     label: 'Přidat dílo',         icon: 'bi-plus-circle' },
  { to: '/admin/users',         label: 'Uživatelé',           icon: 'bi-people' },
  { to: '/admin/users/pending', label: 'Čekající registrace', icon: 'bi-person-check' },
]
</script>

<template>
  <div class="admin-layout">
    <aside class="admin-sidebar">
      <div class="sidebar-header">
        <div class="sidebar-eyebrow">Administrace</div>
        <div class="sidebar-title">Správa galerie</div>
      </div>

      <nav class="nav flex-column gap-1">
        <RouterLink
          v-for="link in links"
          :key="link.to"
          :to="link.to"
          class="sidebar-link"
          active-class="active"
        >
          <i :class="['bi', link.icon]"></i>
          <span>{{ link.label }}</span>
        </RouterLink>
      </nav>

      <hr class="sidebar-divider" />

      <RouterLink to="/gallery" class="sidebar-link muted">
        <i class="bi bi-arrow-left"></i>
        <span>Zpět do galerie</span>
      </RouterLink>
    </aside>

    <main class="admin-content">
      <div class="container-fluid px-4 py-4 px-lg-5 py-lg-5">
        <RouterView />
      </div>
    </main>
  </div>
</template>

<style scoped>
.admin-layout {
  display: flex;
  min-height: calc(100vh - var(--nav-h, 72px));
}

.admin-sidebar {
  width: 260px;
  min-width: 260px;
  background: var(--color-dark);
  color: rgba(255, 255, 255, 0.85);
  padding: 1.75rem 1.25rem;
  border-right: 1px solid rgba(255, 255, 255, 0.04);
  display: flex;
  flex-direction: column;
}

.sidebar-header {
  margin-bottom: 1.75rem;
  padding: 0 0.5rem;
}
.sidebar-eyebrow {
  font-size: 0.7rem;
  letter-spacing: 0.24em;
  text-transform: uppercase;
  color: var(--color-accent);
  font-weight: 600;
  margin-bottom: 0.35rem;
}
.sidebar-title {
  font-family: var(--font-serif);
  font-size: 1.35rem;
  font-weight: 600;
  color: #fff;
}

.admin-content {
  flex: 1;
  background: var(--color-bg);
  min-width: 0;
}

.sidebar-link {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  color: rgba(255, 255, 255, 0.7);
  border-radius: 8px;
  padding: 0.6rem 0.85rem;
  font-size: 0.93rem;
  font-weight: 500;
  transition: background-color .2s ease, color .2s ease;
  text-decoration: none;
}
.sidebar-link i {
  font-size: 1.05rem;
  width: 20px;
  text-align: center;
}
.sidebar-link:hover {
  background-color: rgba(255, 255, 255, 0.06);
  color: #fff;
}
.sidebar-link.active {
  background-color: rgba(200, 164, 93, 0.18);
  color: var(--color-accent);
  font-weight: 600;
}
.sidebar-link.muted {
  color: rgba(255, 255, 255, 0.5);
  font-size: 0.88rem;
}
.sidebar-link.muted:hover {
  color: #fff;
}

.sidebar-divider {
  border: 0;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  margin: 1.25rem 0;
}

@media (max-width: 768px) {
  .admin-layout { flex-direction: column; }
  .admin-sidebar {
    width: 100%;
    min-width: 0;
    padding: 1rem;
  }
}
</style>
