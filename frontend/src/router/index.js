import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/',
    component: () => import('../components/layout/AppLayout.vue'),
    children: [
      {
        path: '',
        name: 'dashboard',
        component: () => import('../views/DashboardView.vue'),
        meta: { title: 'Dashboard', icon: 'home' }
      },
      {
        path: 'transactions',
        name: 'transactions',
        component: () => import('../views/TransactionsView.vue'),
        meta: { title: 'Transaksi', icon: 'swap' }
      },
      {
        path: 'budgets',
        name: 'budgets',
        component: () => import('../views/BudgetsView.vue'),
        meta: { title: 'Budget', icon: 'wallet' }
      },
      {
        path: 'goals',
        name: 'goals',
        component: () => import('../views/GoalsView.vue'),
        meta: { title: 'Goals', icon: 'target' }
      },
      {
        path: 'reports',
        name: 'reports',
        component: () => import('../views/ReportsView.vue'),
        meta: { title: 'Laporan', icon: 'chart' }
      },
      {
        path: 'calculator',
        name: 'calculator',
        component: () => import('../views/CalculatorView.vue'),
        meta: { title: 'Kalkulator', icon: 'calculator' }
      },
      {
        path: 'categories',
        name: 'categories',
        component: () => import('../views/CategoriesView.vue'),
        meta: { title: 'Kategori', icon: 'tags' }
      },
      {
        path: 'members',
        name: 'members',
        component: () => import('../views/MembersView.vue'),
        meta: { title: 'Anggota', icon: 'users' }
      },
    ]
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router
