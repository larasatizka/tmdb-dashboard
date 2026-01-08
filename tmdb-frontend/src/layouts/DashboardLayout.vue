<template>
  <div>
    <Navbar @toggle="collapsed = !collapsed" />

    <div class="d-flex">
      <Sidebar :collapsed="collapsed" />

      <main class="flex-fill p-4 bg-light">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script>
import Navbar from '../components/Navbar.vue'
import Sidebar from '../components/Sidebar.vue'

export default {
  components: { Navbar, Sidebar },
  data() {
    return {
      collapsed: false
    }
  }
}
</script>
