<script setup>
import { useRoute } from 'vue-router';
import PageHeader from '@/components/PageHeader.vue';

const route = useRoute();
</script>

<template>
    <PageHeader :title="route.meta.title" />
    <div class="card p-10 text-center text-slate-500">
        <p class="text-lg font-medium text-slate-700">Halaman ini belum dibuat.</p>
        <p class="mt-1 text-sm">Bagian: {{ route.meta.owner }}</p>
    </div>
</template>
