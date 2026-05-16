<script setup>
import { RouterLink, RouterView } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
auth.loadUserFromStorage()
auth.fetchUser()
</script>

<template>
  <div class="app-shell">
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top app-nav">
      <div class="container">
        <RouterLink class="navbar-brand d-flex align-items-center gap-2" to="/">
          <img src="@/assets/images/logo_white.png" alt="Logo" width="36" height="36" />
          <span class="brand-text">Soukromá galerie</span>
        </RouterLink>

        <button
          class="navbar-toggler d-lg-none"
          type="button"
          data-bs-toggle="offcanvas"
          data-bs-target="#offcanvasNav"
          aria-controls="offcanvasNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Mobile offcanvas -->
        <div
          class="offcanvas offcanvas-end text-bg-dark d-lg-none"
          tabindex="-1"
          id="offcanvasNav"
          aria-labelledby="offcanvasNavLabel"
        >
          <div class="offcanvas-header">
            <h5 class="offcanvas-title text-white" id="offcanvasNavLabel">Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
          </div>
          <div class="offcanvas-body">
            <ul class="navbar-nav flex-grow-1">
              <li class="nav-item mb-1">
                <RouterLink class="nav-link" to="/" data-bs-dismiss="offcanvas">Domů</RouterLink>
              </li>
              <li class="nav-item mb-1">
                <RouterLink class="nav-link" to="/gallery" data-bs-dismiss="offcanvas">Galerie</RouterLink>
              </li>
            </ul>
            <ul v-if="auth.isAdmin" class="list-unstyled mt-3">
              <li class="px-3 mb-2"><span class="text-uppercase small text-accent fw-semibold">Admin</span></li>
              <li class="nav-item mb-1"><RouterLink class="nav-link" to="/admin/items" data-bs-dismiss="offcanvas">Seznam děl</RouterLink></li>
              <li class="nav-item mb-1"><RouterLink class="nav-link" to="/admin/items/add" data-bs-dismiss="offcanvas">Přidat dílo</RouterLink></li>
              <li class="nav-item mb-1"><RouterLink class="nav-link" to="/admin/users" data-bs-dismiss="offcanvas">Uživatelé</RouterLink></li>
              <li class="nav-item mb-1"><RouterLink class="nav-link" to="/admin/users/pending" data-bs-dismiss="offcanvas">Čekající</RouterLink></li>
            </ul>
            <div class="mt-4">
              <template v-if="!auth.isAuthenticated">
                <RouterLink class="btn btn-outline-light w-100 mb-2" to="/login" data-bs-dismiss="offcanvas">Přihlásit se</RouterLink>
                <RouterLink class="btn btn-warning w-100" to="/register" data-bs-dismiss="offcanvas">Registrovat</RouterLink>
              </template>
              <template v-else>
                <div class="text-light small mb-2 px-1">
                  Přihlášen jako <strong>{{ auth.user?.name }}</strong>
                </div>
                <button class="btn btn-outline-light w-100" @click.prevent="auth.logout()">Odhlásit se</button>
              </template>
            </div>
          </div>
        </div>

        <!-- Desktop nav -->
        <div class="collapse navbar-collapse d-none d-lg-flex">
          <ul class="navbar-nav me-auto">
            <li class="nav-item">
              <RouterLink class="nav-link" to="/">Domů</RouterLink>
            </li>
            <li class="nav-item">
              <RouterLink class="nav-link" to="/gallery">Galerie</RouterLink>
            </li>
            <li class="nav-item dropdown" v-if="auth.isAdmin">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                <i class="bi bi-shield-lock me-1"></i> Admin
              </a>
              <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow">
                <li><RouterLink class="dropdown-item" to="/admin/items"><i class="bi bi-images me-2"></i>Seznam děl</RouterLink></li>
                <li><RouterLink class="dropdown-item" to="/admin/items/add"><i class="bi bi-plus-circle me-2"></i>Přidat dílo</RouterLink></li>
                <li><hr class="dropdown-divider" /></li>
                <li><RouterLink class="dropdown-item" to="/admin/users"><i class="bi bi-people me-2"></i>Uživatelé</RouterLink></li>
                <li><RouterLink class="dropdown-item" to="/admin/users/pending"><i class="bi bi-person-check me-2"></i>Čekající registrace</RouterLink></li>
              </ul>
            </li>
          </ul>

          <div class="d-flex align-items-center gap-2">
            <template v-if="!auth.isAuthenticated">
              <RouterLink class="btn btn-outline-light btn-sm" to="/login">Přihlásit se</RouterLink>
              <RouterLink class="btn btn-warning btn-sm" to="/register">Registrovat</RouterLink>
            </template>
            <template v-else>
              <span class="text-light small me-2 d-none d-md-inline">
                <i class="bi bi-person-circle me-1"></i>{{ auth.user?.name }}
              </span>
              <button class="btn btn-outline-light btn-sm" @click.prevent="auth.logout()">
                <i class="bi bi-box-arrow-right me-1"></i>Odhlásit
              </button>
            </template>
          </div>
        </div>
      </div>
    </nav>

    <main class="app-main">
      <RouterView />
    </main>

    <footer class="site-footer">
      <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
          <span class="brand">Soukromá galerie</span>
          <span class="opacity-50">·</span>
          <span>© {{ new Date().getFullYear() }}</span>
        </div>
        <div class="d-flex gap-3">
          <RouterLink to="/">Domů</RouterLink>
          <RouterLink to="/gallery">Galerie</RouterLink>
        </div>
      </div>
    </footer>
  </div>
</template>

<style scoped>
.app-shell {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}
.app-main {
  flex: 1;
}

.app-nav {
  background: rgba(20, 18, 16, 0.95);
  backdrop-filter: saturate(140%) blur(8px);
  border-bottom: 1px solid rgba(255, 255, 255, 0.06);
  min-height: var(--nav-h, 72px);
}

.brand-text {
  font-family: var(--font-serif);
  font-size: 1.25rem;
  font-weight: 600;
  letter-spacing: 0.01em;
}

.app-nav .nav-link {
  position: relative;
  color: rgba(255, 255, 255, 0.78);
  padding: 0.4rem 0.85rem;
  margin: 0 0.15rem;
  border-radius: 6px;
  font-weight: 500;
  font-size: 0.95rem;
  transition: color .2s ease, background-color .2s ease;
}
.app-nav .nav-link:hover {
  color: #fff;
  background-color: rgba(255, 255, 255, 0.06);
}
.app-nav .nav-link.router-link-exact-active {
  color: var(--color-accent, #c8a45d);
}
.app-nav .nav-link.router-link-exact-active::after {
  content: '';
  position: absolute;
  left: 0.85rem;
  right: 0.85rem;
  bottom: 0;
  height: 2px;
  background: var(--color-accent, #c8a45d);
  border-radius: 2px;
}

.dropdown-menu-dark {
  background: #1f1c19;
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 10px;
  padding: 0.5rem;
}
.dropdown-menu-dark .dropdown-item {
  border-radius: 6px;
  padding: 0.5rem 0.75rem;
  font-size: 0.92rem;
}
.dropdown-menu-dark .dropdown-item:hover {
  background: rgba(200, 164, 93, 0.18);
  color: #fff;
}
</style>
