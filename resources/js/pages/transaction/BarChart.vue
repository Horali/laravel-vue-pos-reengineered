<script setup>
import { computed } from 'vue';

/** A small bar chart without a chart library. points: [{ label: 'Sen 1', value: 3 }, ...] */
const props = defineProps({
    points: { type: Array, required: true },
    valueLabel: { type: String, default: '' },
});

const max = computed(() => Math.max(1, ...props.points.map((point) => point.value)));
const gridLines = computed(() => {
    const step = Math.max(1, Math.ceil(max.value / 4));
    return Array.from({ length: Math.ceil(max.value / step) + 1 }, (_, index) => index * step).reverse();
});
const top = computed(() => gridLines.value[0] || 1);
</script>

<template>
    <div class="flex h-72 gap-3">
        <!-- y axis -->
        <div class="flex flex-col justify-between pb-6 text-right text-xs text-slate-400">
            <span v-for="line in gridLines" :key="line">{{ line }}</span>
        </div>

        <div class="relative flex-1">
            <div class="absolute inset-x-0 top-0 bottom-6 flex flex-col justify-between">
                <div v-for="line in gridLines" :key="line" class="border-t border-dashed border-slate-200" />
            </div>

            <div class="relative flex h-full items-end gap-2 sm:gap-4">
                <div v-for="(point, index) in points" :key="point.label" class="group flex h-full flex-1 flex-col items-center justify-end">
                    <div class="relative flex w-full flex-1 items-end justify-center pb-px">
                        <div
                            class="w-full max-w-12 rounded-t-lg bg-brand-500 transition group-hover:bg-brand-700"
                            :style="{ height: `${(point.value / top) * 100}%`, minHeight: point.value ? '4px' : '0' }"
                        />
                        <!-- The last tooltip is right-aligned so it stays inside the chart on narrow screens. -->
                        <span
                            class="pointer-events-none absolute -top-1 -translate-y-full rounded-md bg-slate-900 px-2 py-1 text-xs whitespace-nowrap text-white opacity-0 transition group-hover:opacity-100"
                            :class="{ 'right-0': index === points.length - 1 }"
                        >
                            {{ valueLabel }} {{ point.value }}
                        </span>
                    </div>
                    <span class="mt-2 h-4 text-xs whitespace-nowrap text-slate-500">{{ point.label }}</span>
                </div>
            </div>
        </div>
    </div>
</template>
