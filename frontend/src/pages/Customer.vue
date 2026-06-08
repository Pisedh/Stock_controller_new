<template>
  <main class="ml-48">
    <!-- Header -->
    <div class="sticky top-0 z-50 bg-white shadow-md">
      <div class="container mx-auto px-4 py-3 flex items-center justify-between">
        <div class="relative flex-grow max-w-md">
          <input
            type="text"
            placeholder="Search..."
            class="w-full border rounded-md py-2 pl-10 pr-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
          <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
        </div>
      </div>
    </div>

    <div class="container mx-auto p-6">
      <button
        v-if="user?.role === 'admin'"
        @click="openAddCustomerModal"
        class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 transition duration-300 mb-6"
      >
        <span class="text-xl">+</span> បន្ថែ​មអតិថិជន
      </button>

      <!-- Customer Table -->
      <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ល.រ</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ឈ្មោះ</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">នាមខ្លួន</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">តួរនាទី</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ហាងសាខា</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="customer in customers" :key="customer.id">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ customer.id }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ customer.name }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ customer.username }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ customer.email }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ customer.role }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ customer.store }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <button
                  v-if="user?.role === 'admin'"
                  @click="editCustomer(customer)"
                  class="text-blue-600 hover:text-blue-800 p-2 rounded-md transition"
                ><i class="fas fa-edit"></i></button>
                <button
                  v-if="user?.role === 'admin'"
                  @click="deleteCustomer(customer.id)"
                  class="text-red-600 hover:text-red-800 p-2 rounded-md transition"
                ><i class="fas fa-trash"></i></button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Modal -->
      <div v-if="isModalOpen" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-1/3">
          <h2 class="text-xl font-bold mb-4">{{ isEditing ? 'Edit Customer' : 'Add Customer' }}</h2>
          <form @submit.prevent="saveCustomer">
            <div class="space-y-4">
              <input v-model="form.name" type="text" placeholder="Name"
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required />
              <input v-model="form.username" type="text" placeholder="Username"
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required />
              <input v-model="form.email" type="email" placeholder="Email"
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required />
              <select v-model="form.role"
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="admin">Admin</option>
                <option value="user">User</option>
              </select>
              <input v-model="form.store" type="text" placeholder="Store"
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required />
              <div class="relative">
                <input v-model="form.store_password" :type="showPassword ? 'text' : 'password'" placeholder="Store Password"
                  class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10" />
                <button type="button"
                  class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-gray-700"
                  @click="showPassword = !showPassword">
                  <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                </button>
              </div>
            </div>
            <div class="mt-6 flex justify-end space-x-4">
              <button type="button" @click="closeModal"
                class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 transition duration-300">Cancel</button>
              <button type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition duration-300">
                {{ isEditing ? 'Update' : 'Save' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </main>
</template>

<script>
import { customerAPI } from '../api'

export default {
  data() {
    return {
      user: JSON.parse(localStorage.getItem('user')),
      customers: [],
      isModalOpen: false,
      isEditing: false,
      showPassword: false,
      form: { id: null, name: '', username: '', email: '', role: 'user', store: '', store_password: '' },
    }
  },
  methods: {
    async fetchCustomers() {
      const { data } = await customerAPI.list()
      this.customers = data
    },
    async saveCustomer() {
      try {
        if (this.isEditing) {
          await customerAPI.update(this.form.id, this.form)
        } else {
          await customerAPI.create(this.form)
        }
        this.fetchCustomers()
        this.closeModal()
      } catch (error) {
        console.error('Error saving customer:', error)
      }
    },
    async deleteCustomer(id) {
      if (!window.confirm('Are you sure you want to delete this user?')) return
      await customerAPI.remove(id)
      this.fetchCustomers()
    },
    openAddCustomerModal() {
      this.isModalOpen = true
      this.isEditing = false
      this.resetForm()
    },
    editCustomer(customer) {
      this.form = { ...customer, store_password: '' }
      this.isEditing = true
      this.isModalOpen = true
    },
    closeModal() {
      this.isModalOpen = false
      this.resetForm()
    },
    resetForm() {
      this.form = { id: null, name: '', username: '', email: '', role: 'user', store: '', store_password: '' }
    },
  },
  mounted() {
    this.fetchCustomers()
  },
}
</script>
