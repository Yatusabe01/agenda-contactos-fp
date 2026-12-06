import { createRouter, createWebHashHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import LoginView from '../views/LoginView.vue'
import RegisterView from '../views/RegisterView.vue'
import ContactsListView from '../views/ContactsListView.vue'
import ContactCreateView from '../views/ContactCreateView.vue'
import ContactEditView from '../views/ContactEditView.vue'
import ContactDetailView from '../views/ContactDetailView.vue'
import ProfileView from '../views/ProfileView.vue'

const router = createRouter({
  history: createWebHashHistory(),
  routes: [
    { path: '/', redirect: '/contactos' },
    { path: '/login', name: 'login', component: LoginView, meta: { guestOnly: true } },
    { path: '/registro', name: 'register', component: RegisterView, meta: { guestOnly: true } },
    { path: '/contactos', name: 'contacts', component: ContactsListView, meta: { requiresAuth: true } },
    { path: '/contactos/nuevo', name: 'contact-create', component: ContactCreateView, meta: { requiresAuth: true } },
    { path: '/contactos/:id', name: 'contact-detail', component: ContactDetailView, meta: { requiresAuth: true } },
    { path: '/contactos/:id/editar', name: 'contact-edit', component: ContactEditView, meta: { requiresAuth: true } },
    { path: '/perfil', name: 'profile', component: ProfileView, meta: { requiresAuth: true } },
    { path: '/:pathMatch(.*)*', redirect: '/contactos' }
  ]
})

router.beforeEach((to) => {
  const auth = useAuthStore()

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return { name: 'login', query: { redirect: to.fullPath } }
  }

  if (to.meta.guestOnly && auth.isAuthenticated) {
    return { name: 'contacts' }
  }

  return true
})

export default router
