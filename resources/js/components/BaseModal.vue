<script setup>
import AppIcon from './AppIcon.vue';

// <BaseModal v-model="open" title="Tambah Produk"> ...form... <template #footer>...buttons...</template></BaseModal>
const open = defineModel({ type: Boolean, default: false });
defineProps({
    title: { type: String, required: true },
    size: { type: String, default: 'max-w-lg' },
});
</script>

<template>
    <Teleport to="body">
        <Transition enter-from-class="opacity-0" leave-to-class="opacity-0" enter-active-class="transition" leave-active-class="transition">
            <div v-if="open" class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/50 p-4 sm:items-center" @mousedown.self="open = false">
                <div class="card w-full" :class="size">
                    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                        <h2 class="text-lg font-semibold text-slate-900">{{ title }}</h2>
                        <button class="text-slate-400 hover:text-slate-600" @click="open = false"><AppIcon name="x" /></button>
                    </div>
                    <div class="px-5 py-4"><slot /></div>
                    <div v-if="$slots.footer" class="flex justify-end gap-2 border-t border-slate-200 px-5 py-4"><slot name="footer" /></div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
