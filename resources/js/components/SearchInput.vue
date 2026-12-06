<script setup>
import { ref, watch } from 'vue';
import AppIcon from './AppIcon.vue';

// v-model gets the text 400 ms after the user stops typing.
const model = defineModel({ type: String, default: '' });
defineProps({ placeholder: { type: String, default: 'Cari...' } });

const text = ref(model.value);
let timer;
watch(text, (value) => {
    clearTimeout(timer);
    timer = setTimeout(() => (model.value = value), 400);
});
</script>

<template>
    <label class="relative block w-full max-w-xs">
        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400"><AppIcon name="search" /></span>
        <input v-model="text" type="search" class="input pl-10" :placeholder="placeholder" />
    </label>
</template>
