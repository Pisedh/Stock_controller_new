<template>
  <aside class="fixed h-screen w-48 bg-gray-800 text-white z-20 transition-all duration-300">
    <div class="p-4 border-b border-gray-700">
      <span class="font-bold text-lg">ShopFlow</span>
    </div>

    <nav class="flex flex-col items-start px-4 py-4 space-y-4">
      <!-- Home -->
      <router-link
        to="/home"
        class="w-full flex items-center p-2 hover:bg-gray-700 rounded transition-colors duration-200"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span class="ml-3">Home</span>
      </router-link>

      <!-- Categories -->
      <div class="relative w-full">
        <button
          @click.prevent="toggleCategoriesMenu"
          class="w-full flex items-center p-2 hover:bg-gray-700 rounded transition-colors duration-200"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
          <span class="ml-3">Categories</span>
        </button>
        <transition name="slide-fade">
          <div
            v-if="isCategoriesMenuOpen"
            class="left-full top-0 bg-white text-black p-2 rounded shadow-lg min-w-[160px] origin-top-left"
          >
            <router-link
              to="/categories/products"
              @click="closeCategoriesMenu"
              class="block px-4 py-2 hover:bg-gray-100 rounded transition-colors duration-200"
            >Products</router-link>
          </div>
        </transition>
      </div>

      <!-- Orders -->
      <router-link
        to="/order"
        class="w-full flex items-center p-2 hover:bg-gray-700 rounded transition-colors duration-200"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        <span class="ml-3">Orders</span>
      </router-link>

      <!-- Users (Admin only) -->
      <router-link
        v-if="user?.role === 'admin'"
        to="/customer"
        class="w-full flex items-center p-2 hover:bg-gray-700 rounded transition-colors duration-200"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        <span class="ml-3">Users</span>
      </router-link>

      <!-- Payments -->
      <router-link
        to="/revenue"
        class="w-full flex items-center p-2 hover:bg-gray-700 rounded transition-colors duration-200"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="ml-3">Payments</span>
      </router-link>

      <!-- Settings (Admin only) -->
      <router-link
        v-if="user?.role === 'admin'"
        to="/setting"
        class="w-full flex items-center p-2 hover:bg-gray-700 rounded transition-colors duration-200"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        <span class="ml-3">Settings</span>
      </router-link>

      <!-- Logout -->
      <button
        @click="logout"
        class="w-full flex items-center p-2 hover:bg-gray-700 rounded transition-colors duration-200"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
        </svg>
        <span class="ml-3">Logout</span>
      </button>
    </nav>
  </aside>
</template>

<script>
import { authAPI } from '../api'

export default {
  data() {
    return {
      user: JSON.parse(localStorage.getItem('user')),
      isCategoriesMenuOpen: false,
    }
  },
  methods: {
    toggleCategoriesMenu() {
      this.isCategoriesMenuOpen = !this.isCategoriesMenuOpen
    },
    closeCategoriesMenu() {
      this.isCategoriesMenuOpen = false
    },
    async logout() {
      try {
        await authAPI.logout()
      } catch (_) {
        // ignore errors — clear local state regardless
      }
      localStorage.removeItem('token')
      localStorage.removeItem('user')
      this.$router.push('/login')
    },
  },
}
</script>

<style scoped>
.slide-fade-enter-active { transition: all 0.3s ease-out; }
.slide-fade-leave-active  { transition: all 0.2s cubic-bezier(1, 0.5, 0.8, 1); }
.slide-fade-enter-from,
.slide-fade-leave-to      { transform: translateY(-20px); opacity: 0; }
</style>
