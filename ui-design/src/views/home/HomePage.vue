<template>
  <div class="hero-bg min-h-[calc(100vh-4rem)]">
    <section class="px-4 md:px-6 lg:px-10 pt-12 md:pt-16 pb-8 md:pb-12 max-w-6xl mx-auto">
      <div class="flex flex-col lg:flex-row items-center gap-8 lg:gap-12">
        <div class="flex-1 space-y-6 order-2 lg:order-1">
          <HomePageHeroSection :current-lang="currentLang" />
        </div>

        <div class="flex-1 grid grid-cols-2 gap-4 max-w-sm w-full order-1 lg:order-2">
          <HomePageStateCardComponents :current-lang="currentLang" />
        </div>
      </div>
    </section>

    <HomePageCardComponents :current-lang="currentLang" />
  </div>
</template>

<script setup>
import { inject } from 'vue'
import HomePageCardComponents from '../../components/home/HomePageCardComponents.vue';
import HomePageHeroSection from '../../components/home/HomePageHeroSection.vue';
import HomePageStateCardComponents from '../../components/home/HomePageStateCardComponents.vue';

const currentLang = inject('currentLang')
</script>
