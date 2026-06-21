<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import {
    FileText,
    Plus,
    Pencil,
    Trash2
} from 'lucide-vue-next'
import { type BreadcrumbItem } from '@/types'
import { ref, computed } from 'vue'
import { can } from '@/lib/can'

interface Document {
    id: number
    doc_name: string
    doc_title: string
    description: string | null
    doc_upload: string
    category_id: number
}

interface Pagination {
    current_page: number
    last_page: number
    per_page: number
    total: number
}

// Breadcrumb
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'ឯកសារ',
        href: '/documents',
    },
]

// Props from backend
const props = defineProps<{
    documents: Document[],
    categories: { id: number, title: string }[],
    pagination: Pagination
}>()

// ✅ Items per page state
const itemsPerPage = ref<number>(parseInt(route().params.per_page) || 10)

// ✅ Category filter state
const selectedCategory = ref<number | null>(null)

// Delete function
function deleteDocument(id: number) {
    if (confirm("Are you want to delete this Final Slide")) {
        router.delete(route('documents.destroy', id));
    }
}

// Change items per page
function changeItemsPerPage() {
    router.get(route('documents.index'), {
        per_page: itemsPerPage.value,
        page: 1
    }, { preserveState: true })
}

// Change page
function changePage(page: number) {
    router.get(route('documents.index'), {
        per_page: itemsPerPage.value,
        page: page
    }, { preserveState: true })
}
</script>

<template>
    <Head title="ឯកសារ" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="overflow-x-auto p-3">

            <!-- Create Button and Items Per Page -->
            <div class="flex justify-between items-center mb-4">
                <Link
                    v-if="can('document.create')"
                    :href="route('documents.create')"
                    class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-blue-600 rounded-md hover:bg-blue-700 transition"
                >
                    <Plus class="w-4 h-4" />
                    បង្កើត​ ឯកសារ
                </Link>

                <!-- Items per page selector -->
                <div class="flex items-center gap-2">
                    <label class="text-xs text-gray-600 dark:text-gray-400">ចំនួនក្នុងមួយទំព័រ:</label>
                    <select v-model="itemsPerPage" @change="changeItemsPerPage"
                        class="appearance-none pl-2 pr-6 py-1 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-xs">
                        <option :value="10">១០</option>
                        <option :value="20">២០</option>
                        <option :value="30">៣០</option>
                        <option :value="40">៤០</option>
                        <option :value="50">៥០</option>
                        <option :value="100">១០០</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 -ml-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>

            <!-- Category Row -->
            <div class="flex flex-wrap gap-2 mt-4 mb-3">

                <!-- All -->
                <button
                    @click="selectedCategory = null"
                    :class="[
                        'px-4 py-1 text-xs font-medium rounded transition',
                        selectedCategory === null
                            ? 'bg-blue-600 text-white'
                            : 'bg-gray-200 text-gray-700 hover:bg-blue-500 hover:text-white'
                    ]"
                >
                    All
                </button>

                <!-- Categories -->
                <button
                    v-for="cat in props.categories"
                    :key="cat.id"
                    @click="selectedCategory = cat.id"
                    :class="[
                        'px-4 py-1 text-xs font-medium rounded transition',
                        selectedCategory === cat.id
                            ? 'bg-blue-600 text-white'
                            : 'bg-gray-200 text-gray-700 hover:bg-blue-500 hover:text-white'
                    ]"
                >
                    {{ cat.title }}
                </button>

            </div>

            <!-- Table -->
            <table class="w-full mt-3 text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3">លរ</th>
                        <th class="px-6 py-3">ឈ្មោះ​ ឯកសារ</th>
                        <th class="px-6 py-3">ចំណងជើង</th>
                        <th class="px-6 py-3">File</th>
                        <th class="px-6 py-3">រៀបរាប់</th>
                        <th class="px-6 py-3 text-center">សកម្មភកម្ម</th>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="(document, index) in props.documents"
                        :key="document.id"
                        class="odd:bg-white even:bg-gray-50 dark:odd:bg-gray-900 dark:even:bg-gray-800"
                    >
                        <td class="px-6 py-2">
                            {{ (props.pagination.current_page - 1) * props.pagination.per_page + index + 1 }}
                        </td>

                        <td class="px-6 py-2">
                            {{ document.doc_name }}
                        </td>

                        <td class="px-6 py-2">
                            {{ document.doc_title }}
                        </td>

                        <!-- File -->
                        <td class="px-6 py-2">
                            <a
                                :href="`/storage/${document.doc_upload}`"
                                target="_blank"
                                class="text-blue-600 hover:underline"
                            >
                                View
                            </a>
                        </td>

                        <!-- Description -->
                        <td class="px-6 py-2">
                            {{ document.description }}
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-2">
                            <div class="flex justify-center gap-2">

                                <Link
                                    :href="route('documents.show', document.id)"
                                    class="p-2 bg-gray-800 rounded hover:bg-gray-700"
                                >
                                    <FileText class="w-4 h-4 text-white" />
                                </Link>

                                <Link
                                    :href="route('documents.edit', document.id)"
                                    class="p-2 bg-blue-500 rounded hover:bg-blue-900"
                                >
                                    <Pencil class="w-4 h-4 text-white" />
                                </Link>

                                <button
                                    @click="deleteDocument(document.id)"
                                    class="p-2 bg-red-500 rounded hover:bg-red-700"
                                >
                                    <Trash2 class="w-4 h-4 text-white" />
                                </button>

                            </div>
                        </td>
                    </tr>

                    <!-- Empty state -->
                    <tr v-if="props.documents.length === 0">
                        <td colspan="6" class="text-center py-4 text-gray-400">
                            No documents found
                        </td>
                    </tr>

                </tbody>
            </table>

            <!-- Pagination -->
            <div v-if="props.pagination.last_page > 1" class="flex justify-center mt-6">
                <div class="flex items-center gap-2">
                    <button @click="changePage(props.pagination.current_page - 1)" :disabled="props.pagination.current_page === 1"
                        :class="['px-3 py-1 rounded text-xs', props.pagination.current_page === 1 ? 'text-gray-400 cursor-not-allowed' : 'text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-800']">
                        មុន
                    </button>
                    <span class="text-xs text-gray-500 dark:text-gray-400">
                        {{ props.pagination.current_page }} / {{ props.pagination.last_page }} ({{ props.pagination.total }} សរុប)
                    </span>
                    <button @click="changePage(props.pagination.current_page + 1)" :disabled="props.pagination.current_page === props.pagination.last_page"
                        :class="['px-3 py-1 rounded text-xs', props.pagination.current_page === props.pagination.last_page ? 'text-gray-400 cursor-not-allowed' : 'text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-800']">
                        បន្ទាប់
                    </button>
                </div>
            </div>

        </div>
    </AppLayout>
</template>