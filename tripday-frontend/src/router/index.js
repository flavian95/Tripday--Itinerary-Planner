import { createRouter, createWebHistory } from 'vue-router'


import HomeView from '../views/HomeView.vue'
import RegisterView from '../views/RegisterView.vue'
import LoginView from '../views/LoginView.vue'
import DashboardView from '../views/DashboardView.vue'
import TermsView from '../views/TermsView.vue'
import PrivacyView from '../views/PrivacyView.vue'
import CookiesView from '../views/CookiesView.vue'
import TripView from '../views/TripView.vue'
import MyTrips from '../views/MyTrips.vue'

const routes = [
  { path: '/', component: HomeView },
  { path: '/register', component: RegisterView },
  { path: '/login', component: LoginView },
  { path: '/dashboard', component: DashboardView },
  { path: '/terms', component: TermsView },
  { path: '/privacy', component: PrivacyView },
  { path: '/cookies', component: CookiesView },
  { path: '/trip', name: 'Trips', component: TripView },
  { path: '/my-trips', component: MyTrips }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
