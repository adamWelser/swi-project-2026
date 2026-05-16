// src/utils/useProtectedImage.js
import { ref } from 'vue'
import api from '@/axios'

export function useProtectedImage() {
  const imageUrl = ref(null)
  const isLoading = ref(false)
  const error = ref(null)

  const loadImage = async (filename) => {
    imageUrl.value = null
    isLoading.value = true
    error.value = null

    try {
      // Corrected: wrap the URL in backticks so that it becomes a template literal
      const response = await api.get(`/secure-image/${filename}`, {
        responseType: 'blob'
      })
      const blobUrl = URL.createObjectURL(response.data)
      imageUrl.value = blobUrl
    } catch (err) {
      console.error('Failed to load protected image:', err)
      error.value = err
    } finally {
      isLoading.value = false
    }
  }

  return {
    imageUrl,
    loadImage,
    isLoading,
    error
  }
}
