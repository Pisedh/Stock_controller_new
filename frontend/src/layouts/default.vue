<template>
  <div class="flex">
    <Sidebar />
    <div class="flex-1">
      <RouterView />
    </div>
  </div>
</template>

<script>
import Sidebar from '../components/Sidebar.vue'
import { RouterView } from 'vue-router'

export default {
  components: { Sidebar, RouterView },
}
</script>
