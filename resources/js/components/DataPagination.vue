<script setup>
import AppIcon from './AppIcon.vue';

// Works with Laravel paginate(): pass the response data (or its "meta") as :meta.
const props = defineProps({ meta: { type: Object, default: null } });
const emit = defineEmits(['change']);

function go(page) {
    if (page >= 1 && page <= props.meta.last_page && page !== props.meta.current_page) {
        emit('change', page);
    }
}
</script>

<template>
    <div v-if="meta && meta.total > 0" class="flex items-center justify-between gap-4 px-4 py-3 text-sm text-slate-500">
        <span>Menampilkan {{ meta.from }}–{{ meta.to }} dari {{ meta.total }} data</span>
        <div class="flex items-center gap-1">
            <button class="btn-secondary px-2" :disabled="meta.current_page === 1" @click="go(meta.current_page - 1)">
                <AppIcon name="chevronLeft" />
            </button>
            <span class="px-3 font-medium text-slate-700">{{ meta.current_page }} / {{ meta.last_page }}</span>
            <button class="btn-secondary px-2" :disabled="meta.current_page === meta.last_page" @click="go(meta.current_page + 1)">
                <AppIcon name="chevronRight" />
            </button>
        </div>
    </div>
</template>
