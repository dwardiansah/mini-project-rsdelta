export const routes = [
  {
    path: '/',
    component: () => import('@/layouts/default.vue'),
    children: [
      {
        path: 'dashboard',
        name: 'dashboard',
        component: () => import('@/pages/dashboard.vue'),
        meta: { requiresAuth: true }
      },
      {
        path: 'dashboard-dokter',
        name: 'dashboard-dokter',
        component: () => import('@/pages/dashboard-dokter.vue'),
        meta: { requiresAuth: true }
      },
      {
        path: 'dashboard-apoteker',
        name: 'dashboard-apoteker',
        component: () => import('@/pages/dashboard-apoteker.vue'),
        meta: { requiresAuth: true }
      },
      {
        path: 'pemeriksaan-list',
        name: 'pemeriksaan-list',
        component: () => import('@/pages/dokter/pemeriksaan/list.vue'),
        meta: { 
          NavigationActivation: 'pemeriksaan-list',
          requiresAuth: true 
        }
      },
      {
        path: 'pemeriksaan-form',
        name: 'pemeriksaan-form',
        component: () => import('@/pages/dokter/pemeriksaan/form.vue'),
        meta: { 
          NavigationActivation: 'pemeriksaan-list',
          requiresAuth: true 
        }
      },
      {
        path: 'pemeriksaan-form/:id',
        name: 'pemeriksaan-id',
        component: () => import('@/pages/dokter/pemeriksaan/form.vue'),
        meta: { 
          NavigationActivation: 'pemeriksaan-list',
          requiresAuth: true 
        }
      },
      {
        path: 'resep-obat-list',
        name: 'resep-obat-list',
        component: () => import('@/pages/resep-obat/list.vue'),
        meta: { 
          NavigationActivation: 'resep-obat',
          requiresAuth: true 
        }
      },
      {
        path: 'resep-obat-form/',
        name: 'resep-obat-form',
        component: () => import('@/pages/resep-obat/form.vue'),
        meta: { 
          NavigationActivation: 'resep-obat',
          requiresAuth: true 
        }
      },
      {
        path: 'resep-obat-detail/:id',
        name: 'resep-obat-id',
        component: () => import('@/pages/resep-obat/detail.vue'),
        meta: { 
          NavigationActivation: 'resep-obat',
          requiresAuth: true 
        }
      },
      {
        path: 'user-list',
        name: 'user-list',
        component: () => import('@/pages/user/list.vue'),
        meta: { 
          NavigationActivation: 'user-list',
          requiresAuth: true 
        }
      },
      {
        path: 'user-form',
        name: 'user-form',
        component: () => import('@/pages/user/form.vue'),
        meta: { 
          NavigationActivation: 'user-list',
          requiresAuth: true 
        }
      },
      {
        path: 'user-form/:id',
        name: 'user-id',
        component: () => import('@/pages/user/form.vue'),
        meta: { 
          NavigationActivation: 'user-list',
          requiresAuth: true 
        }
      },
    ],
  },
  {
    path: '/',
    component: () => import('@/layouts/blank.vue'),
    children: [
      {
        path: 'login',
        name: 'login',
        component: () => import('@/pages/login.vue'),
        meta: { unauthenticatedOnly: true, public: true }
      },
      {
        path: '/:pathMatch(.*)*',
        name: 'not-authorized',
        component: () => import('@/pages/[...error].vue'),
      },
    ],
  },
]
