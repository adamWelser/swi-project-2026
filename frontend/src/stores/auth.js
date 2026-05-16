import { ref, computed } from 'vue'
import { defineStore } from 'pinia'
import api from '@/axios'
import { useRouter } from 'vue-router'

export const useAuthStore = defineStore('auth', () => {
    const user = ref(null)
    const token = ref(localStorage.getItem('token') || '')
    const router = useRouter()

    // Fetch user profile using the token
    async function fetchUser() {
        if (!token.value) return
        try {
            const res = await api.get('/api/v1/user/me')
            user.value = res.data
            localStorage.setItem('user', JSON.stringify(res.data))
        } catch (err) {
            console.error('Chyba při načítání uživatele:', err)
            logout()
        }
    }

    // Login with credentials, get token, then fetch user
    async function login(credentials) {
        try {
            const res = await api.post('/api/v1/auth/authenticate', credentials)
            token.value = res.data.access_token
            localStorage.setItem('token', token.value)
            await fetchUser()
            router.push('/gallery')
        } catch (err) {
            throw err
        }
    }

    async function logout(skipServerCall = false) {
        try {
            if (!skipServerCall) {
                await api.post('/api/v1/auth/logout') // this may fail if token is expired
              }
            token.value = ''
            user.value = null
            localStorage.removeItem('token')
            localStorage.removeItem('user')
            router.push('/login')
        } catch (err) {
            throw err
        }
    }

    function loadUserFromStorage() {
        const savedUser = localStorage.getItem('user')
        if (savedUser) {
            user.value = JSON.parse(savedUser)
        }
    }

    return {
        user,
        token,
        login,
        logout,
        fetchUser,
        loadUserFromStorage,
        isAuthenticated: computed(() => !!token.value),
        isAdmin: computed(() => user.value?.role === 'ADMIN')
    }
})
