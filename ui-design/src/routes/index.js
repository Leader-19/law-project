// router/index.js
import { createRouter, createWebHistory } from 'vue-router'
import HomePage from '../views/home/HomePage.vue'
import DashboardPage from '../views/dashboard/DashboardPage.vue'
import DocumentsPage from '../views/documents/DocumentsPage.vue'
import DonatePage from '../views/donates/DonatePage.vue'

const routes = [
  {
    path: '/',
    name: 'home-page',
    component: HomePage
  },
  {
    path: '/dashboard',
    name: 'dashboard-page',
    component: DashboardPage
  },
  {
    path : '/documents',
    name : 'documents-page',
    component : DocumentsPage
  },
  {
    path : '/donate',
    name : 'donate-use',
    component : DonatePage
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router