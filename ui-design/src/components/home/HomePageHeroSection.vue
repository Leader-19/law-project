<template>

    <div
        class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-100 dark:bg-brand-900/40 text-brand-600 dark:text-brand-400 text-sm font-medium">
        <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
        {{ currentLang === 'en' ? '✨ New: AI Assistant is live!' : '✨ ថ្មី: AI Assistant នឹងដំណើរការឆាម់ៗ!' }}
    </div>
    <h1
        class="font-display font-extrabold text-4xl md:text-5xl lg:text-6xl leading-tight text-gray-900 dark:text-white">
        {{ currentLang === 'en' ? 'Build Faster.' : 'បង្កើតលឿន។' }}<br>
        <span class="gradient-text">{{ currentLang === 'en' ? 'Think Smarter.' : 'គិតឆ្លាត។' }}</span>
    </h1>
    <p class="text-base md:text-lg text-gray-600 dark:text-gray-400 max-w-xl leading-relaxed">
        {{ currentLang === 'en'
            ? 'Nexus is your all-in-one platform for managing, creating, and scaling — powered by cutting-edge AI.'
            : 'Sharing Documents គឺជាវេទិការបស់អ្នកសម្រាប់គ្រប់គ្រង បង្កើត និងពង្រីក — ដំណើរការដោយ AI ទំនើប។' }}
    </p>
    <!-- <div class="flex flex-wrap gap-3">
        <button
            class="px-6 py-3 bg-brand-600 hover:bg-brand-700 text-white rounded-xl font-semibold text-sm shadow-lg shadow-brand-500/30 transition-all hover:-translate-y-0.5 active:translate-y-0">
            {{ currentLang === 'en' ? 'Get Started Free' : 'ចាប់ផ្តើមដោយឥតគិតថ្លៃ' }}
        </button>
        <button
            class="px-6 py-3 border border-gray-200 dark:border-gray-700 hover:border-brand-400 dark:hover:border-brand-500 text-gray-700 dark:text-gray-300 rounded-xl font-semibold text-sm transition-all hover:-translate-y-0.5">
            {{ currentLang === 'en' ? 'View Demo' : 'មើលការបង្ហាញ' }}
        </button>
    </div> -->
</template>