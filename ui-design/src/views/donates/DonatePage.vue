<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-10 px-4">
    <div class="max-w-4xl mx-auto">

      <!-- Header -->
      <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
          💙 Support Our Work
        </h1>
        <p class="mt-3 text-gray-500 dark:text-gray-400">
          Your donation helps us maintain and improve this platform.
        </p>
      </div>

      <!-- Donation Cards -->
      <div class="grid md:grid-cols-3 gap-6">

        <!-- Small -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow hover:shadow-lg transition">
          <h2 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Supporter</h2>
          <p class="text-2xl font-bold mt-2">$5</p>
          <p class="text-sm text-gray-500 mt-2">Buy us a coffee ☕</p>
          <button class="mt-4 w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-xl">
            Donate
          </button>
        </div>

        <!-- Medium -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border-2 border-blue-500">
          <h2 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Contributor</h2>
          <p class="text-2xl font-bold mt-2">$15</p>
          <p class="text-sm text-gray-500 mt-2">Help us grow 🚀</p>
          <button class="mt-4 w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-xl">
            Donate
          </button>
        </div>

        <!-- Large -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow hover:shadow-lg transition">
          <h2 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Sponsor</h2>
          <p class="text-2xl font-bold mt-2">$50</p>
          <p class="text-sm text-gray-500 mt-2">Support development ❤️</p>
          <button class="mt-4 w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-xl">
            Donate
          </button>
        </div>

      </div>

      <!-- Custom Donation -->
      <div class="mt-10 bg-white dark:bg-gray-800 rounded-2xl p-6 shadow">
        <h2 class="text-lg font-semibold text-gray-700 dark:text-gray-200 mb-4">
          Custom Amount
        </h2>

        <div class="flex gap-3">
          <input
            v-model="amount"
            type="number"
            placeholder="Enter amount"
            class="flex-1 px-4 py-2 rounded-xl bg-gray-100 dark:bg-gray-700 outline-none"
          />

          <button
            @click="handleDonate"
            class="bg-green-500 hover:bg-green-600 text-white px-6 rounded-xl"
          >
            Donate
          </button>
        </div>
      </div>

      <!-- Payment Methods -->
      <div class="mt-10 text-center">
        <p class="text-gray-500 mb-3">We accept:</p>

        <div class="flex justify-center gap-4 text-sm">
          <span class="px-3 py-1 bg-gray-200 dark:bg-gray-700 rounded-lg">Visa</span>
          <span class="px-3 py-1 bg-gray-200 dark:bg-gray-700 rounded-lg">MasterCard</span>
          <span class="px-3 py-1 bg-gray-200 dark:bg-gray-700 rounded-lg">PayPal</span>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const amount = ref('')

const handleDonate = () => {
  if (!amount.value || amount.value <= 0) {
    alert('Please enter a valid amount')
    return
  }

  alert(`Thank you for donating $${amount.value}!`)
}
</script>