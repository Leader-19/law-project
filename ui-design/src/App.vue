<template>
  <div :class="isDark ? 'dark' : ''">
    <div
      class="min-h-screen bg-gray-50 dark:bg-[#0d0d17] text-gray-900 dark:text-gray-100 transition-colors duration-300">
      <!-- Navbar -->
      <Navbar :isDark="isDark" :currentLang="currentLang" :activePage="activePage"
        @toggle-sidebar="sidebarOpen = !sidebarOpen" @toggle-dark="toggleDark" @set-page="setActivePage" />

      <!-- Sidebar -->
      <Sidebar :sidebarOpen="sidebarOpen" :isMobile="isMobile" :currentLang="currentLang" :activePage="activePage"
        @close="sidebarOpen = true" @set-page="setActivePage" />

      <!-- Main Content -->
      <main :class="['min-h-screen pt-16 transition-all duration-300',
        sidebarOpen ? 'lg:pl-72' : 'lg:pl-0']">
        <!-- Home Page -->
        <RouterView />
        <!-- Footer -->
        <Footer :currentLang="currentLang" />
      </main>

      <!-- Chat Widget -->
      <ChatWidget :chatOpen="chatOpen" :currentLang="currentLang" @toggle-chat="chatOpen = !chatOpen" />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import Navbar from './layouts/Navbar.vue'
import Sidebar from './layouts/Sidebar.vue'
import HomePage from './views/home/HomePage.vue'
import DashboardPage from './views/dashboard/DashboardPage.vue'
import ChatWidget from './components/ai-assistants/ChatWidget.vue'
import Footer from './layouts/Footer.vue'

// State
const isDark = ref(false)
const sidebarOpen = ref(true)
const isMobile = ref(false)
const currentLang = ref('en')
const activePage = ref('home')
const chatOpen = ref(false)

// Functions
const toggleDark = () => {
  isDark.value = !isDark.value
  if (isDark.value) {
    document.documentElement.classList.add('dark')
  } else {
    document.documentElement.classList.remove('dark')
  }
}

const setActivePage = (page) => {
  activePage.value = page
  sidebarOpen.value = false
}

const handleResize = () => {
  isMobile.value = window.innerWidth < 1024
  if (window.innerWidth >= 1024) {
    sidebarOpen.value = true
  } else {
    sidebarOpen.value = false
  }
}

// Lifecycle
onMounted(() => {
  handleResize()
  window.addEventListener('resize', handleResize)
})

onUnmounted(() => {
  window.removeEventListener('resize', handleResize)
})
</script>
