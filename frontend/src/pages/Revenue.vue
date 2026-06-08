<template>
  <main class="ml-48">
    <!-- Alert -->
    <div v-if="alert.show" class="fixed top-20 right-4 z-50">
      <div class="bg-white p-4 rounded-lg shadow-lg w-64">
        <p class="text-sm font-medium">{{ alert.message }}</p>
        <div class="absolute bottom-0 left-0 h-1 bg-blue-500 rounded-bl-lg" :style="{ width: alert.progress + '%' }"></div>
      </div>
    </div>

    <div class="container mx-auto px-4 py-6">
      <h1 class="text-2xl font-bold mb-6">Payments</h1>
      <table class="min-w-full bg-white border border-gray-300">
        <thead>
          <tr>
            <th class="py-2 px-4 border-b"></th>
            <th class="py-2 px-4 border-b">Image</th>
            <th class="py-2 px-4 border-b">ID</th>
            <th class="py-2 px-4 border-b">Name</th>
            <th class="py-2 px-4 border-b">Price</th>
            <th class="py-2 px-4 border-b">Discount</th>
            <th class="py-2 px-4 border-b">Quantity</th>
            <th class="py-2 px-4 border-b">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="payment in payments" :key="payment.id">
            <td class="py-2 px-4 border-b text-center">
              <input type="checkbox" v-model="selectedPayments" :value="payment" class="form-checkbox h-5 w-5" />
            </td>
            <td class="py-2 px-4 border-b text-center">
              <img :src="payment.image || 'https://placehold.co/64x64?text=?'" alt="Product" class="w-16 h-16 object-cover mx-auto rounded" />
            </td>
            <td class="py-2 px-4 border-b text-center">{{ payment.product_id }}</td>
            <td class="py-2 px-4 border-b text-center">{{ payment.name }}</td>
            <td class="py-2 px-4 border-b text-center">{{ payment.price }}$</td>
            <td class="py-2 px-4 border-b text-center">{{ payment.discount }}%</td>
            <td class="py-2 px-4 border-b text-center">{{ payment.quantity }}</td>
            <td class="py-2 px-4 border-b text-center">
              <button @click="confirmDeletePayment(payment.id)" class="bg-red-500 text-white px-3 py-1 rounded-md mr-2">
                <i class="fas fa-trash"></i>
              </button>
              <button @click="printLabel([payment])" class="bg-blue-500 text-white px-3 py-1 rounded-md">
                <i class="fas fa-print"></i> Print
              </button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Footer total -->
      <div v-if="selectedPayments.length > 0" class="fixed bottom-0 left-48 right-0 bg-white shadow-lg p-4 border-t">
        <div class="flex justify-between items-center">
          <div class="text-xl font-bold">Total Price: ${{ totalPrice.toFixed(2) }}</div>
          <button @click="printLabel(selectedPayments)"
            class="bg-green-500 text-white px-6 py-2 rounded-md hover:bg-green-600 transition">
            Finish and Print ({{ selectedPayments.length }})
          </button>
        </div>
      </div>

      <!-- Hidden print area -->
      <div v-if="printData" id="printArea" class="hidden">
        <div class="p-4 w-64 bg-white">
          <h2 class="text-center font-bold text-lg mb-2 border-b pb-2">Payment</h2>
          <div v-for="(item, index) in printData" :key="index" class="text-sm space-y-2">
            <div class="grid grid-cols-2">
              <span class="font-medium">Product Name:</span>
              <span class="text-right">{{ item.name }}</span>
            </div>
            <div class="grid grid-cols-2">
              <span class="font-medium">Price:</span>
              <span class="text-right">${{ item.price }}</span>
            </div>
            <div class="grid grid-cols-2">
              <span class="font-medium">Discount:</span>
              <span class="text-right">{{ item.discount }}%</span>
            </div>
            <div class="grid grid-cols-2">
              <span class="font-medium">Quantity:</span>
              <span class="text-right">{{ item.quantity }}</span>
            </div>
            <div class="grid grid-cols-2">
              <span class="font-medium">Subtotal:</span>
              <span class="text-right">${{ (item.price * (1 - item.discount / 100) * item.quantity).toFixed(2) }}</span>
            </div>
            <hr class="my-4 border-t border-gray-300" v-if="index < printData.length - 1" />
          </div>
          <div class="mt-4 pt-4 border-t">
            <div class="grid grid-cols-2">
              <span class="font-bold">Total Price:</span>
              <span class="text-right font-bold text-xl">${{ totalPrice.toFixed(2) }}</span>
            </div>
          </div>
          <div class="mt-6 text-center">
            <img src="https://barcode.tec-it.com/barcode.ashx?data=123456789&code=Code128&dpi=96" alt="Barcode" class="w-full h-12 mx-auto" />
          </div>
          <div class="mt-4 text-sm">
            <div class="grid grid-cols-2">
              <span class="font-medium">Manufacturer:</span><span class="text-right">NextUp Store</span>
            </div>
            <div class="grid grid-cols-2">
              <span class="font-medium">Address:</span><span class="text-right">Battambang, Cambodia</span>
            </div>
            <div class="grid grid-cols-2">
              <span class="font-medium">Contact:</span><span class="text-right">+855 012 xxx xxx</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

<script>
import { paymentAPI } from '../api'

export default {
  data() {
    return {
      payments: [],
      selectedPayments: [],
      printData: null,
      alert: { show: false, message: '', progress: 0, interval: null },
    }
  },
  computed: {
    totalPrice() {
      return this.selectedPayments.reduce((total, p) => {
        return total + p.price * (1 - p.discount / 100) * p.quantity
      }, 0)
    },
  },
  methods: {
    async fetchPayments() {
      const { data } = await paymentAPI.list()
      this.payments = data
    },
    async confirmDeletePayment(id) {
      if (!window.confirm('Are you sure you want to delete this payment?')) return
      try {
        await paymentAPI.remove(id)
        this.fetchPayments()
        this.showAlert('Payment deleted successfully!')
      } catch { this.showAlert('Error deleting payment') }
    },
    printLabel(payments) {
      this.printData = payments
      this.$nextTick(() => {
        const printElement = document.getElementById('printArea')
        const win = window.open('', '_blank')
        win.document.write(`<html><head><title>Print</title><style>
          body{font-family:Arial,sans-serif;margin:0;padding:0}
          .grid{display:grid;grid-template-columns:repeat(2,1fr);gap:4px}
          .text-right{text-align:right}.font-medium{font-weight:500}
          hr{border-top:1px solid #ccc;margin:10px 0}.text-center{text-align:center}
        </style></head><body>${printElement.innerHTML}</body></html>`)
        win.document.close()
        win.print()
        this.selectedPayments = []
      })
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
  mounted() { this.fetchPayments() },
}
</script>
