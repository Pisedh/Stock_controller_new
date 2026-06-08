// src/api/index.js
// ─────────────────────────────────────────────────────────────
// Central Axios instance for all backend calls.
// Base URL reads from .env (VITE_API_URL) → defaults to
// http://localhost:8000/api
// ─────────────────────────────────────────────────────────────

import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
  withCredentials: true, // required for Sanctum cookie auth
})

// ── Request interceptor: attach Bearer token ──────────────────
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

// ── Response interceptor: handle 401 globally ─────────────────
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token')
      localStorage.removeItem('user')
      window.location.href = '/login'
    }
    return Promise.reject(error)
  },
)

export default api

// ─── Auth ────────────────────────────────────────────────────
export const authAPI = {
  login: (credentials) => api.post('/login', credentials),
  logout: () => api.post('/logout'),
  me: () => api.get('/me'),
}

// ─── Customers (Users) ───────────────────────────────────────
export const customerAPI = {
  list: () => api.get('/customers'),
  create: (data) => api.post('/customers', data),
  update: (id, data) => api.put(`/customers/${id}`, data),
  remove: (id) => api.delete(`/customers/${id}`),
}

// ─── Products ────────────────────────────────────────────────
export const productAPI = {
  list: () => api.get('/products'),
  create: (formData) =>
    api.post('/products', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    }),
  update: (id, formData) =>
    api.post(`/products/${id}`, formData, {
      // Laravel doesn't support PUT with multipart; use POST + _method
      headers: { 'Content-Type': 'multipart/form-data' },
    }),
  updateStock: (id, stock) => api.post(`/products/${id}/stock`, { stock }),
  remove: (id) => api.delete(`/products/${id}`),
}

// ─── Orders ──────────────────────────────────────────────────
export const orderAPI = {
  list: () => api.get('/orders'),
  create: (data) => api.post('/orders', data),
  updateQuantity: (id, quantity) => api.put(`/orders/${id}`, { quantity }),
  remove: (id) => api.delete(`/orders/${id}`),
}

// ─── Payments ────────────────────────────────────────────────
export const paymentAPI = {
  list: () => api.get('/payments'),
  create: (data) => api.post('/payments', data),
  remove: (id) => api.delete(`/payments/${id}`),
}

// ─── Stats ───────────────────────────────────────────────────
export const statsAPI = {
  summary: () => api.get('/stats'),
  monthlyRevenue: () => api.get('/monthly-revenue'),
}
