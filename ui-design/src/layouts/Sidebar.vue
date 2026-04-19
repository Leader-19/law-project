<template>
  <!-- Mobile Overlay -->
  <transition name="fade">
    <div v-if="sidebarOpen && isMobile" class="fixed inset-0 z-30 overlay" @click="$emit('close')">
    </div>
  </transition>

  <!-- Sidebar -->
  <aside :class="['sidebar-glass fixed left-0 top-16 bottom-0 z-30 w-72 overflow-y-auto transition-transform duration-300',
    sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
    !sidebarOpen && 'lg:w-0 lg:overflow-hidden']"
    style="transition: transform 0.3s cubic-bezier(.4,0,.2,1), width 0.3s;">

    <div class="p-4 space-y-6">
      <!-- Search -->
      <!-- <div class="relative">
        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
          fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35" />
        </svg>
        <input type="text" :placeholder="currentLang === 'en' ? 'Search...' : 'ស្វែងរក...'"
          class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-gray-100 dark:bg-gray-800/80 text-sm text-gray-700 dark:text-gray-300 placeholder-gray-400 border-none outline-none focus:ring-2 focus:ring-brand-400/50 transition" />
      </div> -->

      <!-- Sidebar Categories -->
      <div v-for="category in sidebarCategories" :key="category.title" class="space-y-1">
        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-gray-500 px-3 mb-2">
          {{ currentLang === 'en' ? category.title : category.titleKh }}
        </p>

        <router-link v-for="item in category.items" :key="item.label" :to="item.to" @click="$emit('close')"
          :class="['w-full flex items-center gap-3 px-3 py-2.5 rounded-xl cursor-pointer transition-all text-sm font-medium text-left',
            activePage === item.page
              ? 'nav-active shadow-lg shadow-brand-500/25'
              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800/60 hover:text-gray-900 dark:hover:text-gray-100']">
          <component :is="item.icon" class="w-4 h-4 flex-shrink-0" />
          <span>{{ currentLang === 'en' ? item.label : item.labelKh }}</span>
          <span v-if="item.badge"
            class="ml-auto text-xs px-2 py-0.5 rounded-full bg-brand-500 text-white font-semibold">
            {{ item.badge }}
          </span>
       
        </router-link>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { useRouter } from 'vue-router'
import HomeIcon from '../icons/HomeIcon.vue'
import DocumentIcon from '../icons/DocumentIcon.vue'
import DonateIcon from '../icons/DonateIcon.vue'

defineProps({
  sidebarOpen: Boolean,
  isMobile: Boolean,
  currentLang: String,
  activePage: String,
})

const emit = defineEmits(['close', 'set-page'])
const router = useRouter()

const sidebarCategories = [
  {
    title: 'Categories',
    titleKh: 'ប្រភេទ',
    items: [
      {
        label: 'Home',
        labelKh: 'ទំព័រដើម',
        page: 'home-page',
        to: '/',
        icon: HomeIcon
      },
      {
        label: 'Documents',
        labelKh: 'ឯកសារ',
        page: 'documents-page',
        to: '/documents',
        icon: DocumentIcon
      },
      {
        label: 'Donate US',
        labelKh: 'Donate US',
        page: 'donate-page',
        to: '/donate',
        icon: DonateIcon,
        new: true
      },
    ]
  },
]
</script>