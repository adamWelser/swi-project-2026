<script setup>
import { RouterLink } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
const auth = useAuthStore()
</script>

<template>
  <section class="hero d-flex flex-column justify-content-center align-items-center text-center">
    <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>

    <div class="position-relative z-1 px-3 px-md-5">
      <div class="eyebrow text-accent mb-3">Privátní kolekce</div>
      <h1 class="mb-4">Vítejte v soukromé galerii</h1>
      <p class="lead mx-auto mb-5" style="max-width: 680px">
        Objevte exkluzivní kolekci uměleckých děl —
        přístupnou pouze přihlášeným a schváleným uživatelům.
      </p>
      <div class="d-flex flex-wrap gap-3 justify-content-center">
        <RouterLink to="/gallery" class="btn btn-warning btn-lg px-4">
          <i class="bi bi-images me-2"></i>Prohlédnout galerii
        </RouterLink>
        <RouterLink v-if="!auth.isAuthenticated" to="/register" class="btn btn-outline-light btn-lg px-4">
          Požádat o přístup
        </RouterLink>
      </div>
    </div>
  </section>
</template>

<style scoped>
.eyebrow {
  font-family: var(--font-sans);
  font-size: 0.78rem;
  letter-spacing: 0.28em;
  text-transform: uppercase;
  font-weight: 600;
  color: var(--color-accent);
}
.text-accent { color: var(--color-accent) !important; }
</style>
