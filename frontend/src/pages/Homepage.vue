<template>
  <div class="ml-48">
    <!-- Header -->
    <div class="sticky top-0 z-50 bg-white shadow-md">
      <div class="container mx-auto px-4 py-3 flex items-center justify-between">
        <div class="text-gray-700 font-semibold text-xl">
          <span>{{ currentTime }}</span>
        </div>
        <div class="flex items-center space-x-6">
          <div class="relative">
            <button @click="showNotifications = !showNotifications">
              <i class="fas fa-bell text-2xl text-gray-700 hover:text-gray-900"></i>
            </button>
            <div v-if="showNotifications" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg">
              <p class="p-2">No new notifications.</p>
            </div>
          </div>
          <div class="relative">
            <button @click="showProfileDropdown = !showProfileDropdown">
              <div class="w-8 h-8 rounded-full bg-gray-600 flex items-center justify-center text-white font-bold">
                {{ userInitial }}
              </div>
            </button>
            <div v-if="showProfileDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50">
              <a href="#" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Profile</a>
              <router-link to="/setting" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Settings</router-link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Hero Slider -->
    <section class="h-[580px]">
      <div class="container mx-auto">
        <div class="relative overflow-hidden h-[580px]">
          <div
            v-for="(slide, index) in img"
            :key="slide.id"
            class="absolute w-full h-full transition-opacity duration-500"
            :class="{ 'opacity-0': index !== currentSlide, 'opacity-100': index === currentSlide }"
          >
            <div class="absolute inset-0 flex flex-col justify-center items-center text-white bg-gradient-to-br from-gray-800 to-gray-600">
              <h2 class="text-3xl font-bold">{{ slide.caption }}</h2>
              <p class="mt-4 text-lg">{{ slide.description }}</p>
              <div class="mt-4 flex space-x-6 text-sm">
                <span>⭐ {{ slide.rateNumber }}</span>
                <span>👁️ {{ slide.viewNumber }}</span>
                <span>🛒 {{ slide.buyNumber }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Stats Cards -->
    <section class="py-5 mx-10 bg-white">
      <div class="container mx-auto">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="bg-gray-100 p-6 rounded-lg shadow-md flex items-center">
            <div class="bg-blue-500 p-3 rounded-full text-white">
              <i class="fas fa-box-open text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-gray-600 font-bold">ទំនិញកម្មងសរុប</p>
              <p class="text-2xl font-bold">{{ stats.total_orders || 0 }}</p>
            </div>
          </div>
          <div class="bg-gray-100 p-6 rounded-lg shadow-md flex items-center">
            <div class="bg-green-500 p-3 rounded-full text-white">
              <i class="fas fa-users text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-gray-600">ចំនួនអ្នកប្រើប្រាស់</p>
              <p class="text-2xl font-bold">{{ stats.total_users || 0 }}</p>
            </div>
          </div>
          <div class="bg-gray-100 p-6 rounded-lg shadow-md flex items-center">
            <div class="bg-purple-500 p-3 rounded-full text-white">
              <i class="fas fa-dollar-sign text-xl"></i>
            </div>
            <div class="ml-4">
              <p class="text-gray-600">ចំនួនទូរទាត់សរុប</p>
              <p class="text-2xl font-bold">{{ stats.total_payments || 0 }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Charts -->
    <section class="flex gap-4 mx-10 pb-10">
      <div class="w-2/3 bg-white p-4 rounded-lg shadow">
        <apexchart type="line" height="350" :options="lineChartOptions" :series="lineChartSeries"></apexchart>
      </div>
      <div class="w-1/3 bg-white p-4 rounded-lg shadow">
        <apexchart type="pie" height="350" :options="pieChartOptions" :series="pieChartSeries"></apexchart>
      </div>
    </section>
  </div>
</template>

<script>
import VueApexCharts from 'vue3-apexcharts'
import { statsAPI } from '../api'

export default {
  components: { apexchart: VueApexCharts },
  data() {
    return {
      showNotifications: false,
      showProfileDropdown: false,
      currentSlide: 0,
      currentTime: '',
      stats: { total_orders: 0, total_users: 0, total_payments: 0, total_revenue: 0 },
      img: [
        {
          id: 1,
          caption: 'សូមស្វាគមន៌មកកាន់ស្តុកទំនិញ🙏!',
          description: 'ប្រព័ន្ធគ្រប់គ្រងស្តុកទំនិញដែលជាទីទុកចិត្ត🛍️',
          rateNumber: 4.5,
          viewNumber: 1200,
          buyNumber: 300,
        },
      ],
      lineChartOptions: {
        chart: { type: 'line', height: 350 },
        xaxis: { categories: [] },
        stroke: { curve: 'smooth' },
        colors: ['#3B82F6'],
        title: { text: 'ចំណូលប្រចាំខែ', align: 'left' },
      },
      lineChartSeries: [{ name: 'Amount', data: [] }],
      pieChartOptions: {
        chart: { type: 'pie' },
        labels: ['អ្នកកម្មង់', 'អ្នកប្រើប្រាស់', 'ការទូរទាត់'],
        colors: ['#3B82F6', '#10B981', '#8B5CF6'],
        title: { text: 'ស្ថិតិសរុប', align: 'left' },
      },
    }
  },
  computed: {
    pieChartSeries() {
      return [this.stats.total_orders, this.stats.total_users, this.stats.total_payments]
    },
    userInitial() {
      const user = JSON.parse(localStorage.getItem('user'))
      return user?.name?.charAt(0).toUpperCase() || 'A'
    },
  },
  mounted() {
    this.updateTime()
    setInterval(this.updateTime, 1000)
    this.fetchStats()
    this.fetchMonthlyRevenue()
  },
  methods: {
    updateTime() {
      this.currentTime = new Date().toLocaleTimeString('en-US', {
        hour12: true, hour: 'numeric', minute: '2-digit', second: '2-digit',
      })
    },
    async fetchStats() {
      try {
        const { data } = await statsAPI.summary()
        this.stats = data
      } catch (error) {
        console.error('Error fetching stats:', error)
      }
    },
    async fetchMonthlyRevenue() {
      try {
        const { data } = await statsAPI.monthlyRevenue()
        this.lineChartOptions = {
          ...this.lineChartOptions,
          xaxis: { categories: data.dates },
        }
        this.lineChartSeries = [{ name: 'Amount', data: data.revenue }]
      } catch (error) {
        console.error('Error fetching monthly revenue:', error)
      }
    },
  },
}
</script>
