<script setup>
import { RouterLink } from 'vue-router'
</script>

<template>
  <div class="section-vh-100">
    <div class="container py-5 text-center">
      <div class="error-code">404</div>
      <h1 class="mb-3">Stránka nenalezena</h1>
      <p class="lead text-muted mx-auto mb-4" style="max-width: 520px">
        Stránka, kterou hledáte, neexistuje nebo byla přesunuta.
      </p>
      <RouterLink class="btn btn-warning btn-lg" to="/">
        <i class="bi bi-house me-2"></i>Zpět na domovskou stránku
      </RouterLink>
    </div>
  </div>
</template>

<style scoped>
.error-code {
  font-family: var(--font-serif);
  font-size: clamp(6rem, 18vw, 12rem);
  font-weight: 700;
  line-height: 1;
  color: var(--color-accent);
  opacity: 0.85;
  margin-bottom: 0.5rem;
}
</style>
