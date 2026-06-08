import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import './style.css'
import VueApexCharts from 'vue3-apexcharts'

createApp(App)
  .use(router)
  .use(VueApexCharts)
  .component('apexchart', VueApexCharts)
  .mount('#app')
