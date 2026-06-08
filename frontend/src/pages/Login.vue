<template>
  <div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white p-6 rounded-lg shadow-lg w-[400px]">
      <h2 class="text-2xl font-bold text-center mb-4">Login</h2>

      <div v-if="errorMessage" class="text-red-500 text-sm text-center mb-3">
        {{ errorMessage }}
      </div>

      <form @submit.prevent="login">
        <div class="mb-4">
          <label class="block text-gray-700">Email</label>
          <input
            v-model="email"
            placeholder="Enter Email"
            type="email"
            class="w-full p-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-300"
            required
          />
        </div>

        <div class="mb-4 relative">
          <label class="block text-gray-700">Password</label>
          <input
            v-model="store_password"
            :type="showPassword ? 'text' : 'password'"
            placeholder="Enter Password"
            class="w-full p-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-300 pr-10"
            required
          />
          <button
            type="button"
            class="absolute inset-y-0 right-0 px-3 flex mt-5 items-center text-gray-500 hover:text-gray-700"
            @click="showPassword = !showPassword"
          >
            <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
          </button>
        </div>

        <button
          type="submit"
          :disabled="loading"
          class="w-full bg-black p-2 text-white font-bold rounded-lg duration-200 transition hover:bg-gray-800 disabled:opacity-50"
        >
          {{ loading ? 'Logging in...' : 'Login' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { authAPI } from '../api'

const email = ref('')
const store_password = ref('')
const errorMessage = ref('')
const showPassword = ref(false)
const loading = ref(false)
const router = useRouter()

const login = async () => {
  errorMessage.value = ''
  loading.value = true
  try {
    const { data } = await authAPI.login({
      email: email.value,
      store_password: store_password.value,
    })

    // Persist token + user
    localStorage.setItem('token', data.token)
    localStorage.setItem('user', JSON.stringify(data.user))

    if (data.user.role === 'admin') {
      router.push('/home')
    } else {
      router.push('/order')
    }
  } catch (error) {
    errorMessage.value =
      error.response?.data?.error || 'Failed to connect to the server.'
  } finally {
    loading.value = false
  }
}
</script>
