<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import api from '@/axios'
import { useProtectedImage } from '@/utils/useProtectedImage'

const route = useRoute()
const id = route.params.id

const item = ref(null)
const imageUrl = ref('')
const loaded = ref(false)

onMounted(async () => {
  try {
    const res = await api.get(`/api/v1/items/${id}`)
    item.value = res.data

    const { imageUrl: url, loadImage } = useProtectedImage()
    await loadImage(item.value.filePath)
    imageUrl.value = url.value
  } catch (err) {
    console.error('Chyba při načítání detailu obrázku:', err)
  } finally {
    loaded.value = true
  }
})
</script>

<template>
  <div class="container py-5" v-if="loaded && item">
    <RouterLink to="/gallery" class="back-link">
      <i class="bi bi-arrow-left"></i> Zpět do galerie
    </RouterLink>

    <div class="row g-5 align-items-start">
      <div class="col-lg-7">
        <div class="detail-img-wrap">
          <img :src="imageUrl" :alt="item.name" />
        </div>
      </div>
      <div class="col-lg-5">
        <div class="detail-meta">
          <div class="eyebrow">Dílo</div>
          <h1>{{ item.name }}</h1>
          <p class="desc">{{ item.description }}</p>
        </div>
      </div>
    </div>
  </div>

  <div v-else-if="loaded && !item" class="container py-5">
    <div class="empty-state">
      <i class="bi bi-exclamation-triangle"></i>
      Špatné URL nebo obrázek neexistuje.
    </div>
  </div>

  <div v-else class="container py-5 text-center text-muted">
    <div class="spinner-border text-secondary mb-2" role="status"></div>
    <div>Načítání detailu obrázku…</div>
  </div>
</template>
