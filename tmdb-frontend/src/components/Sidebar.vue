<template>
  <aside :class="['sidebar', { collapsed }]">
    <ul class="nav flex-column pt-3">
        <router-link to="/" class="nav-link d-flex align-items-center">
            <i class="fas fa-chart-pie icon"></i>
            <span class="text">Dashboard</span>
        </router-link>

        <router-link to="/movies" class="nav-link d-flex align-items-center">
            <i class="fas fa-film icon"></i>
            <span class="text">Movies</span>
        </router-link>
    </ul>
  </aside>
</template>

<script>
export default {
  props: {
    collapsed: Boolean
  }
}
</script>

<style scoped>
.sidebar {
  width: 220px;
  background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  min-height: 100vh;
  transition: width 0.25s ease;
}

/* COLLAPSED STATE */
.sidebar.collapsed {
  width: 64px;
}

/* LINK */
.nav-link {
  color: #cbd5e1;
  padding: 12px 16px;
  transition: background 0.2s;
}

.nav-link:hover {
  background: rgba(255, 255, 255, 0.08);
}

/* ICON */
.icon {
  font-size: 1.25rem;
  width: 32px;
  text-align: center;
}

/* TEXT */
.text {
  white-space: nowrap;
  transition: opacity 0.2s, width 0.2s;
}

/* HIDE TEXT WHEN COLLAPSED */
.sidebar.collapsed .text {
  opacity: 0;
  width: 0;
  overflow: hidden;
}

/* ACTIVE */
.router-link-active {
  background: rgba(255, 255, 255, 0.12);
  color: #fff;
}

.sidebar {
  transition: width 0.25s ease, box-shadow 0.25s;
}

.sidebar:hover {
  box-shadow: 4px 0 20px rgba(0, 0, 0, 0.12);
}

</style>
