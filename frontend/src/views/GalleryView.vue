<script setup>
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import api from '@/axios'
import { useProtectedImage } from '@/utils/useProtectedImage'

const items = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    const response = await api.get('/api/v1/items')
    const fetchedItems = response.data

    for (const item of fetchedItems) {
      const { imageUrl, loadImage } = useProtectedImage()
      await loadImage(item.filePath)
      item.imageUrl = imageUrl.value
    }

    items.value = fetchedItems
  } catch (error) {
    console.error('Error fetching items:', error)
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div class="container py-5">
    <header class="text-center mb-5">
      <div class="eyebrow">Kolekce</div>
      <h1 class="gallery-title">Galerie děl</h1>
      <p class="gallery-subtitle">
        Aktuálně vystavená díla v privátní sbírce.
      </p>
    </header>

    <div v-if="loading" class="text-center py-5 text-muted">
      <div class="spinner-border text-secondary mb-2" role="status"></div>
      <div>Načítám galerii…</div>
    </div>

    <div v-else-if="!items.length" class="empty-state">
      <i class="bi bi-image"></i>
      Galerie je zatím prázdná.
    </div>

    <div v-else class="row g-4">
      <div class="col-sm-6 col-md-4 col-lg-3" v-for="item in items" :key="item.uid">
        <RouterLink :to="`/gallery/${item.uid}`" class="art-card d-block">
          <div class="art-card-media">
            <img :src="item.imageUrl" :alt="item.name" />
          </div>
          <div class="art-card-body">
            <h3 class="art-card-title">{{ item.name }}</h3>
            <p class="art-card-desc">{{ item.description }}</p>
            <span class="art-card-link">Zobrazit dílo →</span>
          </div>
        </RouterLink>
      </div>
    </div>
  </div>
</template>
