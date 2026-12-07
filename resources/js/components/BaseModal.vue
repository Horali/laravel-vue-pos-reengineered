<script setup>
import { nextTick, onBeforeUnmount, ref, useId, watch } from 'vue';
import AppIcon from './AppIcon.vue';

// <BaseModal v-model="open" title="Tambah Produk"> ...form... <template #footer>...buttons...</template></BaseModal>
const open = defineModel({ type: Boolean, default: false });
defineProps({
    title: { type: String, required: true },
    size: { type: String, default: 'max-w-lg' },
});

const titleId = useId();
const dialog = ref(null);
let lastFocused = null;

const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

function focusables() {
    return dialog.value ? [...dialog.value.querySelectorAll(FOCUSABLE)].filter((el) => el.offsetParent !== null) : [];
}

// Escape closes the modal. Tab and Shift+Tab stay inside it.
function onKeydown(event) {
    if (event.key === 'Escape') {
        event.preventDefault();
        open.value = false;
        return;
    }
    if (event.key !== 'Tab') return;

    const items = focusables();
    if (!items.length) {
        event.preventDefault();
        return;
    }
    const first = items[0];
    const last = items[items.length - 1];
    if (!dialog.value.contains(document.activeElement)) {
        event.preventDefault();
        (event.shiftKey ? last : first).focus();
    } else if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
    }
}

watch(open, async (isOpen) => {
    if (isOpen) {
        document.addEventListener('keydown', onKeydown);
        lastFocused = document.activeElement;
        await nextTick();
        // First form field if there is one, else the close button.
        const items = focusables();
        (items.find((el) => el.matches('input, select, textarea')) ?? items[0])?.focus();
        return;
    }
    document.removeEventListener('keydown', onKeydown);
    if (lastFocused?.isConnected) lastFocused.focus();
    lastFocused = null;
}, { immediate: true });

onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
</script>

<template>
    <Teleport to="body">
        <Transition enter-from-class="opacity-0" leave-to-class="opacity-0" enter-active-class="transition" leave-active-class="transition">
            <div
                v-if="open"
                class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/50 p-4 sm:items-center"
                @mousedown.self="open = false"
            >
                <div ref="dialog" class="card w-full" :class="size" role="dialog" aria-modal="true" :aria-labelledby="titleId">
                    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                        <h2 :id="titleId" class="text-lg font-semibold text-slate-900">{{ title }}</h2>
                        <button type="button" class="text-slate-400 hover:text-slate-600" aria-label="Tutup" @click="open = false"><AppIcon name="x" /></button>
                    </div>
                    <div class="px-5 py-4"><slot /></div>
                    <div v-if="$slots.footer" class="flex justify-end gap-2 border-t border-slate-200 px-5 py-4"><slot name="footer" /></div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
