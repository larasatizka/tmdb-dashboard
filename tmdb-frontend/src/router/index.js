import { createRouter, createWebHistory } from 'vue-router'
import Movies from '../views/Movies.vue'
import DashboardLayout from '../layouts/DashboardLayout.vue'

const routes = [
  {
    path: '/',
    component: DashboardLayout,
    children: [
      { path: '', component: () => import('../views/Dashboard.vue') },
      { path: 'movies', component: () => import('../views/Movies.vue') }
    ]
  }  
]

export default createRouter({
  history: createWebHistory(),
  routes
})
