<template>
  <main class="ml-48">
    <!-- Alert -->
    <div v-if="alert.show" class="fixed top-20 right-4 z-50">
      <div class="bg-white p-4 rounded-lg shadow-lg w-64">
        <p class="text-sm font-medium">{{ alert.message }}</p>
        <div class="absolute bottom-0 left-0 h-1 bg-blue-500 rounded-bl-lg" :style="{ width: alert.progress + '%' }"></div>
      </div>
    </div>

    <!-- Search Bar -->
    <div class="sticky top-0 z-50 bg-white shadow-md">
      <div class="container mx-auto px-4 py-3 flex items-center justify-between">
        <div class="relative flex-grow max-w-md">
          <input
            type="text"
            placeholder="ស្វែងរកមុខទំនិញ..."
            v-model="searchQuery"
            class="w-full border rounded-md py-2 pl-10 pr-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
          <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
        </div>
      </div>
    </div>

    <button
      v-if="user?.role === 'admin'"
      @click="openAddProductModal"
      class="bg-black mt-4 ml-4 text-white px-4 py-2 rounded-md mb-6"
    >
      <span>+</span> បន្ថែ​មផលិតផល
    </button>

    <!-- Product Grid -->
    <div class="grid grid-cols-5 gap-6 px-4 pb-8">
      <div v-for="product in filteredProducts" :key="product.id" class="bg-white rounded-lg p-4 shadow-md">
        <img
          :src="product.image || 'https://placehold.co/200x200?text=No+Image'"
          alt="Product"
          class="w-full h-48 object-cover mb-4 rounded"
        />
        <h3 class="font-semibold text-lg">{{ product.name }}</h3>
        <p class="text-sm text-gray-500">{{ product.description }}</p>
        <p class="font-bold text-blue-500">{{ product.price }}$</p>
        <p class="text-red-500">Discount: {{ product.discount }}%</p>
        <select v-model="product.stock" @change="updateStock(product)" class="mt-2 p-1 border rounded w-full">
          <option value="in_stock">ក្នុងស្តុក</option>
          <option value="out_of_stock">អស់ស្តុក</option>
        </select>
        <div class="mt-4 flex space-x-2 flex-wrap gap-y-2">
          <button v-if="user?.role === 'admin'" @click="editProduct(product)"
            class="bg-blue-500 text-white px-3 py-1 rounded-md text-sm">កែប្រែ</button>
          <button v-if="user?.role === 'admin'" @click="deleteProduct(product.id)"
            class="bg-red-500 text-white px-3 py-1 rounded-md text-sm">លុប</button>
          <button @click="orderProduct(product)"
            class="bg-green-500 text-white px-3 py-1 rounded-md text-sm">កម្មង់</button>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <div v-if="isModalOpen" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6 w-1/3">
        <h2 class="text-xl font-bold text-center mb-4">{{ isEditing ? 'Edit Product' : 'បញ្ចូលមុខទំនិញ' }}</h2>
        <form @submit.prevent="saveProduct">
          <div class="space-y-4">
            <input v-model="form.name" type="text" placeholder="ឈ្មោះទំនិញ"
              class="w-full px-4 py-2 border rounded-md" required />
            <input v-model="form.description" type="text" placeholder="ពណ៌នាអំពីទំនិញ"
              class="w-full px-4 py-2 border rounded-md" />
            <input v-model="form.price" type="number" step="0.01" placeholder="តម្លៃ"
              class="w-full px-4 py-2 border rounded-md" required />
            <input v-model="form.discount" type="number" step="0.01" placeholder="បញ្ចុះតម្លៃ"
              class="w-full px-4 py-2 border rounded-md" />
            <select v-model="form.stock" class="w-full px-4 py-2 border rounded-md bg-transparent" required>
              <option value="in_stock">ក្នុងស្តុក</option>
              <option value="out_of_stock">អស់ស្តុក</option>
            </select>
            <input type="file" @change="handleFileChange" class="w-full px-4 py-2 border rounded-md" />
            <p v-if="isEditing && !newImage" class="text-sm text-gray-500">Current image: {{ form.image }}</p>
          </div>
          <div class="mt-6 flex justify-end space-x-4">
            <button type="button" @click="closeModal" class="bg-gray-500 text-white px-4 py-2 rounded-md">Cancel</button>
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-md">{{ isEditing ? 'Update' : 'Save' }}</button>
          </div>
        </form>
      </div>
    </div>
  </main>
</template>

<script>
import { productAPI, orderAPI } from '../api'

export default {
  data() {
    return {
      user: JSON.parse(localStorage.getItem('user')),
      products: [],
      filteredProducts: [],
      searchQuery: '',
      isModalOpen: false,
      isEditing: false,
      newImage: null,
      form: { id: null, name: '', description: '', price: '', discount: '', image: '', stock: 'in_stock' },
      alert: { show: false, message: '', progress: 0, interval: null },
    }
  },
  watch: {
    searchQuery(query) {
      const q = query.toLowerCase()
      this.filteredProducts = q
        ? this.products.filter(p => p.name.toLowerCase().includes(q))
        : this.products
    },
  },
  methods: {
    async fetchProducts() {
      const { data } = await productAPI.list()
      this.products = data
      this.filteredProducts = data
    },
    handleFileChange(event) {
      this.newImage = event.target.files[0]
    },
    async saveProduct() {
      const formData = new FormData()
      formData.append('name', this.form.name)
      formData.append('description', this.form.description)
      formData.append('price', this.form.price)
      formData.append('discount', this.form.discount || 0)
      formData.append('stock', this.form.stock)
      if (this.newImage) {
        formData.append('image', this.newImage)
      }
      // Laravel workaround: POST with _method=PUT for file uploads
      if (this.isEditing) {
        formData.append('_method', 'PUT')
      }

      try {
        if (this.isEditing) {
          await productAPI.update(this.form.id, formData)
        } else {
          await productAPI.create(formData)
        }
        this.fetchProducts()
        this.closeModal()
        this.showAlert(this.isEditing ? 'Product updated!' : 'Product added!')
      } catch (error) {
        this.showAlert('Error saving product')
      }
    },
    openAddProductModal() { this.isModalOpen = true; this.isEditing = false; this.resetForm() },
    editProduct(product) { this.form = { ...product }; this.isEditing = true; this.isModalOpen = true; this.newImage = null },
    closeModal() { this.isModalOpen = false; this.resetForm() },
    resetForm() { this.form = { id: null, name: '', description: '', price: '', discount: '', image: '', stock: 'in_stock' }; this.newImage = null },
    async deleteProduct(id) {
      try {
        await productAPI.remove(id)
        this.fetchProducts()
        this.showAlert('Product deleted')
      } catch { this.showAlert('Error deleting product') }
    },
    async orderProduct(product) {
      try {
        await orderAPI.create({
          product_id: product.id, name: product.name, price: product.price,
          discount: product.discount, image: product.image, quantity: 1,
        })
        this.showAlert('Product ordered successfully!')
      } catch { this.showAlert('Error ordering product') }
    },
    async updateStock(product) {
      try {
        await productAPI.updateStock(product.id, product.stock)
        this.showAlert('Stock status updated!')
      } catch { this.showAlert('Error updating stock') }
    },
    showAlert(message) {
      clearInterval(this.alert.interval)
      this.alert = { show: true, message, progress: 0 }
      this.alert.interval = setInterval(() => {
        if (this.alert.progress >= 100) { clearInterval(this.alert.interval); this.alert.show = false }
        else this.alert.progress += 2
      }, 40)
    },
  },
  mounted() { this.fetchProducts() },
}
</script>
