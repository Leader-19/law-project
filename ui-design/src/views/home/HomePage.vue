<template>
  <div class="hero-bg min-h-[calc(100vh-4rem)]">
    <!-- Hero Section -->
    <section class="px-4 md:px-6 lg:px-10 pt-12 md:pt-16 pb-8 md:pb-12 max-w-6xl mx-auto">
      <div class="flex flex-col lg:flex-row items-center gap-8 lg:gap-12">
        <div class="flex-1 space-y-6 order-2 lg:order-1">
          <HomePageHeroSection />
        </div>

        <!-- Stats Cards -->
        <div class="flex-1 grid grid-cols-2 gap-4 max-w-sm w-full order-1 lg:order-2">
          <HomePageStateCardComponents />
        </div>
      </div>
    </section>

    <!-- HomePageCardComponents -->

    <HomePageCardComponents />
  </div>
</template>

<script setup>
import HomePageCardComponents from '../../components/home/HomePageCardComponents.vue';
import HomePageHeroSection from '../../components/home/HomePageHeroSection.vue';
import HomePageStateCardComponents from '../../components/home/HomePageStateCardComponents.vue';
defineProps({
  currentLang: String,
})

import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL
})

</script>
