import { createRouter, createWebHistory } from 'vue-router'
import MahasiswaList from '../views/MahasiswaList.vue'
import MahasiswaForm from '../views/MahasiswaForm.vue'
import MahasiswaDetail from '../views/MahasiswaDetail.vue'

const routes = [
  {
    path: '/',
    redirect: '/mahasiswa'
  },
  {
    path: '/mahasiswa',
    name: 'MahasiswaList',
    component: MahasiswaList,
    meta: { title: 'Daftar Mahasiswa' }
  },
  {
    path: '/mahasiswa/create',
    name: 'MahasiswaCreate',
    component: MahasiswaForm,
    meta: { title: 'Tambah Mahasiswa' }
  },
  {
    path: '/mahasiswa/:id',
    name: 'MahasiswaDetail',
    component: MahasiswaDetail,
    meta: { title: 'Detail Mahasiswa' }
  },
  {
    path: '/mahasiswa/:id/edit',
    name: 'MahasiswaEdit',
    component: MahasiswaForm,
    meta: { title: 'Edit Mahasiswa' }
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: () => import('../views/NotFound.vue'),
    meta: { title: '404 - Not Found' }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Navigation guard untuk set page title
router.beforeEach((to, from, next) => {
  document.title = to.meta.title || 'Manajemen Mahasiswa'
  next()
})

export default router