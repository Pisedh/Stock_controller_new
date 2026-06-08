import { createRouter, createWebHistory } from 'vue-router'
import HomePage from '../pages/Homepage.vue'
import Order from '../pages/Order.vue'
import Customer from '../pages/Customer.vue'
import Revenue from '../pages/Revenue.vue'
import Growth from '../pages/Growth.vue'
import Report from '../pages/Report.vue'
import Setting from '../pages/Setting.vue'
import Login from '../pages/Login.vue'
import Profile from '../pages/Profile.vue'
import Blank from '../layouts/blank.vue'
import Default from '../layouts/default.vue'

const routes = [
  { path: '/', redirect: '/home' },

  {
    path: '/',
    component: Blank,
    children: [{ path: 'login', name: 'Login', component: Login }],
  },

  {
    path: '/',
    component: Default,
    children: [
      {
        path: '/home',
        component: HomePage,
        meta: { requiresAuth: true, allowedRoles: ['admin'] },
      },
      { path: '/order', name: 'Order', component: Order },
      {
        path: '/customer',
        component: Customer,
        meta: { requiresAuth: true, allowedRoles: ['admin'] },
      },
      {
        path: '/categories/:category',
        name: 'Category',
        component: () => import('../pages/Categories.vue'),
        props: true,
      },
      {
        path: '/categories/products',
        name: 'Products',
        component: () => import('../pages/Products.vue'),
      },
      {
        path: '/growth',
        component: Growth,
        meta: { requiresAuth: true, allowedRoles: ['admin'] },
      },
      { path: '/revenue', name: 'Revenue', component: Revenue },
      {
        path: '/report',
        component: Report,
        meta: { requiresAuth: true, allowedRoles: ['admin'] },
      },
      {
        path: '/setting',
        component: Setting,
        meta: { requiresAuth: true, allowedRoles: ['admin'] },
      },
    ],
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to, from, next) => {
  const user = JSON.parse(localStorage.getItem('user'))
  if (to.meta.requiresAuth) {
    if (!user) {
      next('/login')
    } else if (to.meta.allowedRoles && !to.meta.allowedRoles.includes(user.role)) {
      next('/order')
    } else {
      next()
    }
  } else {
    next()
  }
})

export default router
