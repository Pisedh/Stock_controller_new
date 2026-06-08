<template>
  <main class="ml-48">
    <!-- Alert -->
    <div v-if="alert.show" class="fixed top-20 right-4 z-50">
      <div class="bg-white p-4 rounded-lg shadow-lg w-64">
        <p class="text-sm font-medium">{{ alert.message }}</p>
        <div class="absolute bottom-0 left-0 h-1 bg-blue-500 rounded-bl-lg" :style="{ width: alert.progress + '%' }"></div>
      </div>
    </div>

    <!-- Confirmation Modal -->
    <div v-if="showConfirmation" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white p-6 rounded-lg w-96">
        <h2 class="text-xl font-bold mb-4">បញ្ចាក់មុខទំនិញ</h2>
        <div class="space-y-2" v-if="selectedOrder">
          <div><label class="font-medium">Product Name:</label>
            <input :value="selectedOrder.name" class="w-full p-1 border rounded" disabled /></div>
          <div><label class="font-medium">Price:</label>
            <input :value="selectedOrder.price + '$'" class="w-full p-1 border rounded" disabled /></div>
          <div><label class="font-medium">Discount:</label>
            <input :value="selectedOrder.discount + '%'" class="w-full p-1 border rounded" disabled /></div>
          <div><label class="font-medium">Quantity:</label>
            <input :value="selectedOrder.quantity" class="w-full p-1 border rounded" disabled /></div>
        </div>
        <div class="mt-6 flex justify-end space-x-3">
          <button @click="showConfirmation = false" class="px-4 py-2 bg-gray-500 text-white rounded-md">Cancel</button>
          <button @click="confirmPayment" class="px-4 py-2 bg-green-500 text-white rounded-md">Confirm</button>
        </div>
      </div>
    </div>

    <!-- Header -->
    <div class="sticky top-0 z-50 bg-white shadow-md">
      <div class="container mx-auto px-4 py-3 flex items-center justify-between">
        <div class="relative flex-grow max-w-md">
          <input type="text" placeholder="Search..."
            class="w-full border rounded-md py-2 pl-10 pr-4 focus:outline-none focus:ring-2 focus:ring-blue-500" />
          <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
        </div>
      </div>
    </div>

    <!-- Order Table -->
    <div class="container mx-auto px-4 py-6">
      <h1 class="text-2xl font-bold mb-6">ការកម្មង</h1>
      <table class="min-w-full bg-white border border-gray-300">
        <thead class="bg-gray-100">
          <tr>
            <th class="py-2 px-4 border-b text-xs font-medium text-gray-500 uppercase tracking-wider">រូបភាព</th>
            <th class="py-2 px-4 border-b text-xs font-medium text-gray-500 uppercase tracking-wider">ល.រ</th>
            <th class="py-2 px-4 border-b text-xs font-medium text-gray-500 uppercase tracking-wider">ឈ្មោះ</th>
            <th class="py-2 px-4 border-b text-xs font-medium text-gray-500 uppercase tracking-wider">តម្លៃ</th>
            <th class="py-2 px-4 border-b text-xs font-medium text-gray-500 uppercase tracking-wider">បញ្ចុះតម្លៃ</th>
            <th class="py-2 px-4 border-b text-xs font-medium text-gray-500 uppercase tracking-wider">បរិមាណ</th>
            <th class="py-2 px-4 border-b text-xs font-medium text-gray-500 uppercase tracking-wider"></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="order in orders" :key="order.id">
            <td class="py-2 px-4 border-b text-center">
              <img
                :src="order.image || 'https://placehold.co/64x64?text=?'"
                alt="Product"
                class="w-16 h-16 object-cover mx-auto rounded"
              />
            </td>
            <td class="py-2 px-4 border-b text-center">{{ order.product_id }}</td>
            <td class="py-2 px-4 border-b text-center">{{ order.name }}</td>
            <td class="py-2 px-4 border-b text-center">{{ order.price }}$</td>
            <td class="py-2 px-4 border-b text-center">{{ order.discount }}%</td>
            <td class="py-2 px-4 border-b text-center">
              <div class="flex items-center justify-center">
                <button @click="changeQuantity(order, order.quantity - 1)"
                  class="px-2 py-1 bg-gray-200 rounded-l">-</button>
                <input
                  type="number"
                  v-model.number="order.quantity"
                  @change="changeQuantity(order, Number(order.quantity))"
                  class="w-12 text-center border-y"
                  min="1"
                />
                <button @click="changeQuantity(order, order.quantity + 1)"
                  class="px-2 py-1 bg-gray-200 rounded-r">+</button>
              </div>
            </td>
            <td class="py-2 px-4 border-b text-center">
              <button @click="confirmDeleteOrder(order.id)" class="bg-red-500 text-white px-3 py-1 rounded-md mr-2">
                <i class="fas fa-trash"></i>
              </button>
              <button @click="buyOrder(order)" class="bg-black text-white px-3 py-1 rounded-md">
                <i class="fas fa-shopping-cart"></i>
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>
</template>

<script>
import { orderAPI, paymentAPI } from '../api'

export default {
  data() {
    return {
      orders: [],
      showConfirmation: false,
      selectedOrder: null,
      alert: { show: false, message: '', progress: 0, interval: null },
    }
  },
  methods: {
    async fetchOrders() {
      const { data } = await orderAPI.list()
      this.orders = data
    },
    async changeQuantity(order, newQuantity) {
      if (newQuantity < 1) return
      try {
        await orderAPI.updateQuantity(order.id, newQuantity)
        order.quantity = newQuantity
      } catch (error) {
        this.showAlert('Error updating quantity')
      }
    },
    async confirmDeleteOrder(orderId) {
      if (!window.confirm('Are you sure you want to delete this order?')) return
      try {
        await orderAPI.remove(orderId)
        this.fetchOrders()
        this.showAlert('Order deleted successfully!')
      } catch { this.showAlert('Error deleting order') }
    },
    buyOrder(order) {
      this.selectedOrder = order
      this.showConfirmation = true
    },
    async confirmPayment() {
      try {
        await paymentAPI.create(this.selectedOrder)
        // Remove from orders
        await orderAPI.remove(this.selectedOrder.id)
        this.showConfirmation = false
        this.showAlert('Payment confirmed successfully!')
        this.$router.push('/revenue')
      } catch { this.showAlert('Error processing payment') }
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
  mounted() { this.fetchOrders() },
}
</script>
