<template>
    <!-- <div class="px-2 md:px-6 lg:px-10 py-8 max-w-6xl mx-auto">
        <h1 class="font-display font-bold text-3xl text-gray-900 dark:text-white mb-8">
            {{ currentLang === 'en' ? 'Documents' : 'ឯកសារ' }}
        </h1>
        
    </div> -->

    <!-- <TableComponents /> -->
    <ListingAllDocumentsPage />

</template>

<script setup>
import ListingAllDocumentsPage from '../../components/documents/ListingAllDocumentsPage.vue';
import TableComponents from '../../components/documents/TableComponents.vue';
</script>
