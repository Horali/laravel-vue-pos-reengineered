<script setup>
import { computed } from 'vue';
import AppIcon from '@/components/AppIcon.vue';

const props = defineProps({
    label: { type: String, required: true },
    value: { type: String, required: true },
    icon: { type: String, required: true },
    /** Change from last month in percent; null hides the badge. */
    growth: { type: Number, default: null },
    note: { type: String, default: '' },
});

const growthText = computed(() => `${props.growth > 0 ? '+' : ''}${props.growth.toLocaleString('id-ID')}%`);
const growthClass = computed(() => {
    if (props.growth > 0) return 'bg-emerald-50 text-emerald-700';
    if (props.growth < 0) return 'bg-rose-50 text-rose-700';
    return 'bg-slate-100 text-slate-600';
});
</script>

<template>
    <div class="card p-5">
        <div class="flex items-start justify-between gap-3">
            <p class="text-sm font-medium text-slate-500">{{ label }}</p>
            <span class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><AppIcon :name="icon" /></span>
        </div>
        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ value }}</p>
        <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-500">
            <span v-if="growth !== null" class="badge" :class="growthClass">{{ growthText }}</span>
            <span>{{ note }}</span>
        </div>
    </div>
</template>
