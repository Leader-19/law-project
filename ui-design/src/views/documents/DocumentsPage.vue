<template>
  <div class="px-4 md:px-6 lg:px-10 py-8 max-w-8xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
      <h1 class="font-display font-bold text-3xl text-gray-900 dark:text-white">
        {{ currentLang === 'en' ? 'Documents' : 'ឯកសារ' }}
      </h1>
      
      <div class="relative w-full sm:w-auto">
        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
          fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35" />
        </svg>
        <input v-model="searchQuery" type="text"
          :placeholder="currentLang === 'en' ? 'Search documents...' : 'ស្វែងរកឯកសារ...'"
          class="w-full sm:w-64 pl-9 pr-4 py-2 rounded-xl bg-gray-100 dark:bg-gray-800 text-sm text-gray-700 dark:text-gray-300 placeholder-gray-400 border-none outline-none focus:ring-2 focus:ring-brand-400/50 transition" />
      </div>
    </div>

    <div v-if="loading" class="text-center py-8">
      <p class="text-gray-500 dark:text-gray-400">Loading documents...</p>
    </div>

    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <div v-for="doc in filteredDocuments" :key="doc.id"
        class="p-5 rounded-2xl bg-white/80 dark:bg-gray-800/80 glass border border-gray-100 dark:border-gray-700/50 hover:shadow-lg transition-shadow">
        <div class="flex items-start gap-3 mb-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 6h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h10a2 2 0 012 2v14a2 2 0 01-2 2z" />
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <h3 class="font-display font-semibold text-lg text-gray-900 dark:text-white truncate">{{ doc.doc_name }}</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ doc.category?.title }}</p>
          </div>
        </div>
        <p class="text-sm text-gray-600 dark:text-gray-300 mb-3 line-clamp-2">{{ doc.description }}</p>
        <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
          <span>{{ formatDate(doc.created_at) }}</span>
          <button @click="viewDocument(doc)"
            class="px-3 py-1 rounded-lg bg-brand-50 dark:bg-brand-900/30 text-brand-600 dark:text-brand-400 hover:bg-brand-100 dark:hover:bg-brand-900/50 transition-colors flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm7.5 0c0 .62-.13 1.21-.36 1.77l-2.5.83a11.5 11.5 0 00-.36-.77l2.5-.83c.23.56.36 1.15.36 1.77zM19.5 12a7.5 7.5 0 01-7.5-7.5v-.75a.75.75 0 011.5 0v.75a6 6 0 106 6v-.75a.75.75 0 01-1.5 0v-.75A7.5 7.5 0 0119.5 12z" />
            </svg>
            {{ currentLang === 'en' ? 'View' : 'មើល' }}
          </button>
        </div>
      </div>
    </div>

    <div v-if="!loading && filteredDocuments.length === 0" class="text-center py-8">
      <p class="text-gray-500 dark:text-gray-400">{{ currentLang === 'en' ? 'No documents found' : 'រកមិនឃីញឯកសារ' }}</p>
    </div>


    <!-- Document Viewer Full-screen -->
    <transition name="fade">
      <div v-if="viewerOpen" class="fixed inset-0 z-50 bg-black" @click.self="closeViewer">
        <div class="w-full h-full flex flex-col">
          <div class="flex items-center justify-between p-4 bg-gray-900 text-white flex-shrink-0">
            <h3 class="font-display font-semibold text-lg truncate">{{ viewingDoc?.doc_name }}</h3>
            <button @click="closeViewer" class="p-2 rounded-lg hover:bg-gray-800 transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div class="flex-1 overflow-hidden">
            <!-- PDF/Image viewer -->
            <iframe 
              v-if="fileExt && ['pdf', 'png', 'jpg', 'jpeg', 'gif'].includes(fileExt)"
              :src="fileUrl" 
              class="w-full h-full border-0 bg-white"
              sandbox="allow-scripts allow-same-origin">
            </iframe>
            
            <!-- HTML content from DOCX - full screen -->
            <iframe 
              v-else-if="isHtmlContent"
              :srcdoc="documentContent"
              class="w-full h-full border-0 bg-white"
              sandbox="allow-scripts">
            </iframe>
            
            <!-- Plain text fallback -->
            <pre v-else-if="documentContent" class="text-sm text-gray-800 dark:text-gray-200 whitespace-pre-wrap font-sans p-8 leading-relaxed bg-white dark:bg-gray-900 h-full overflow-y-auto">{{ documentContent }}</pre>
            
            <!-- No content fallback -->
            <div v-else class="w-full h-full flex flex-col items-center justify-center text-center p-8 bg-white dark:bg-gray-900">
              <p class="text-sm text-gray-500">
                {{ currentLang === 'en' ? 'Cannot preview this file type.' : 'មិនអាចបង្ហាញឯកសារប្រភេទនេះបានទេ' }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, computed, inject, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'
import { API_BASE, API_URL } from '../../config/env.js'

const currentLang = inject('currentLang')
const route = useRoute()

const documents = ref([])
const loading = ref(false)
const selectedCategory = ref(null)
const searchQuery = ref('')
const viewerOpen = ref(false)
const viewingDoc = ref(null)
const documentContent = ref('')

watch(() => route.query.search, (newVal) => {
  if (newVal) {
    searchQuery.value = newVal
  }
}, { immediate: true })

const fileExt = computed(() => {
  return viewingDoc.value?.doc_upload?.split('.').pop()?.toLowerCase()
})

const isHtmlContent = computed(() => {
  return documentContent.value && documentContent.value.includes('<')
})

const fileUrl = computed(() => {
  return `${API_URL}/storage/${viewingDoc.value?.doc_upload}`
})

const filteredDocuments = computed(() => {
  let result = documents.value
  
  if (selectedCategory.value) {
    result = result.filter(doc => doc.category_id === selectedCategory.value)
  }
  
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    result = result.filter(doc => 
      doc.doc_name?.toLowerCase().includes(query) ||
      doc.doc_title?.toLowerCase().includes(query) ||
      doc.description?.toLowerCase().includes(query) ||
      doc.category?.title?.toLowerCase().includes(query)
    )
  }
  
  return result
})

const fetchDocuments = async () => {
  loading.value = true
  try {
    const response = await axios.get(`${API_BASE}/documents`)
    if (response.data.status === 'success') {
      documents.value = response.data.documents || []
    }
  } catch (error) {
    console.error('Error fetching documents:', error)
  } finally {
    loading.value = false
  }
}

const formatDate = (dateStr) => {
  if (!dateStr) return ''
  const date = new Date(dateStr)
  return date.toLocaleDateString(currentLang === 'en' ? 'en-US' : 'km-KH')
}

const viewDocument = async (doc) => {
  viewingDoc.value = doc
  viewerOpen.value = true
  documentContent.value = ''
  
  if (fileExt.value === 'docx') {
    try {
      const response = await axios.get(`${API_BASE}/documents/${doc.id}/content`)
      documentContent.value = response.data.content || ''
    } catch (error) {
      console.error('Error fetching document content:', error)
      documentContent.value = 'Content extraction failed: ' + error.message
    }
  }
}

const closeViewer = () => {
  viewerOpen.value = false
  viewingDoc.value = null
  documentContent.value = ''
}

onMounted(() => {
  const catId = route.query.category
  if (catId) {
    selectedCategory.value = parseInt(catId)
  }
  fetchDocuments()
})

watch(() => route.query.category, (newVal) => {
  selectedCategory.value = newVal ? parseInt(newVal) : null
})
</script>
