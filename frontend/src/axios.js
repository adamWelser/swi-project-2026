import axios from 'axios'
import { useAuthStore } from '@/stores/auth'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8082'
})

api.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

api.interceptors.response.use(
  response => response,
  async error => {
    if (error.response && error.response.status === 401) {
      const auth = useAuthStore()
      try {
        await auth.logout(true)
      } catch (e) {
        console.error('Logout failed after 401:', e)
      }
    }
    return Promise.reject(error)
  }
)


export default api
