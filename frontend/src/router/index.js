import { createRouter, createWebHistory } from 'vue-router'

import HomeView from '@/views/HomeView.vue'
import LoginView from '@/views/LoginView.vue'
import RegisterView from '@/views/RegisterView.vue'
import GalleryView from '@/views/GalleryView.vue'
import ItemDetail from '@/views/ItemDetail.vue'

import AddItem from '@/views/admin/AddItem.vue'
import EditItem from '@/views/admin/EditItem.vue'
import ItemList from '@/views/admin/ItemList.vue'
import UserList from '@/views/admin/UserList.vue'
import PendingUsers from '@/views/admin/PendingUsers.vue'
import UserEdit from '@/views/admin/UserEdit.vue'
import AdminLayout from '@/views/admin/AdminLayout.vue'


import Error404 from '@/views/errors/Error404.vue'

const routes = [
  { path: '/', name: 'home', component: HomeView },
  { path: '/login', name: 'login', component: LoginView },
  { path: '/register', name: 'register', component: RegisterView },
  { path: '/gallery', name: 'gallery', component: GalleryView },
  { path: '/gallery/:id', name: 'item-detail', component: ItemDetail },

  {
    path: '/admin',
    component: AdminLayout,
    meta: { requiresAdmin: true },
    children: [
      { path: '', redirect: { name: 'admin-items' } },
      { path: 'items', name: 'admin-items', component: ItemList },
      { path: 'items/add', name: 'admin-add', component: AddItem },
      { path: 'item/edit/:id', name: 'admin-edit', component: EditItem },
      { path: 'users', name: 'admin-users', component: UserList },
      { path: 'users/pending', name: 'admin-pending', component: PendingUsers },
      { path: 'users/edit/:id', name: 'admin-user-edit', component: UserEdit },
    ],
  },
  { path: '/:pathMatch(.*)*', name: 'error-404', component: Error404 }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})

// Ochrana rout
router.beforeEach((to, from, next) => {
  const user = JSON.parse(localStorage.getItem('user'))
  const token = localStorage.getItem('token')
  const isAuthenticated = !!token
  const isAdmin = user?.role === 'ADMIN'

  const requiresAdmin = to.matched.some(r => r.meta.requiresAdmin)

  if (requiresAdmin && !isAuthenticated) {
    return next('/login')
  }

  if (requiresAdmin && !isAdmin) {
    return next('/gallery')
  }

  if ((to.path === '/login' || to.path === '/register') && isAuthenticated) {
    return next('/gallery')
  }

  if (to.path.startsWith('/gallery') && !isAuthenticated) {
    return next('/login')
  }

  next()
})

export default router
