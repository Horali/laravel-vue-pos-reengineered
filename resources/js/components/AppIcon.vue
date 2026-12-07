<script setup>
// Outline icons (24x24, stroke). Add a new icon by adding its path here.
const paths = {
    home: 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10',
    store: 'M3 9l1.5-5h15L21 9M3 9h18M3 9a3 3 0 006 0 3 3 0 006 0 3 3 0 006 0M5 12v8h14v-8M10 20v-5h4v5',
    grid: 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z',
    cart: 'M3 3h2l2.4 12.2a2 2 0 002 1.6h7.7a2 2 0 002-1.5L21 8H6M9 21a1 1 0 100-2 1 1 0 000 2zm9 0a1 1 0 100-2 1 1 0 000 2z',
    clock: 'M12 7v5l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    archive: 'M4 7h16M5 7l1 13h12l1-13M9 11h6M3 4h18v3H3z',
    tag: 'M7 7h.01M3 3h8l10 10-8 8L3 11V3z',
    user: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0',
    users: 'M17 20a5 5 0 00-10 0M12 11a4 4 0 100-8 4 4 0 000 8zM22 20a4 4 0 00-4-4M2 20a4 4 0 014-4',
    box: 'M21 8l-9-5-9 5 9 5 9-5zM3 8v8l9 5 9-5V8M12 13v8',
    percent: 'M19 5L5 19M7 9a2 2 0 100-4 2 2 0 000 4zm10 10a2 2 0 100-4 2 2 0 000 4z',
    chart: 'M4 20V10M10 20V4M16 20v-7M22 20H2',
    logout: 'M15 17l5-5-5-5M20 12H9M12 21H5a2 2 0 01-2-2V5a2 2 0 012-2h7',
    menu: 'M4 6h16M4 12h16M4 18h16',
    x: 'M6 6l12 12M18 6L6 18',
    search: 'M21 21l-4.3-4.3M11 18a7 7 0 100-14 7 7 0 000 14z',
    plus: 'M12 5v14M5 12h14',
    edit: 'M4 20h4L19 9l-4-4L4 16v4zM14 6l4 4',
    trash: 'M4 7h16M10 11v6M14 11v6M5 7l1 13h12l1-13M9 7V4h6v3',
    eye: 'M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zm10 3a3 3 0 100-6 3 3 0 000 6z',
    chevronLeft: 'M15 18l-6-6 6-6',
    chevronRight: 'M9 18l6-6-6-6',
    printer: 'M6 9V3h12v6M6 18H4v-7h16v7h-2M8 14h8v7H8z',
    download: 'M12 3v12M7 10l5 5 5-5M4 21h16',
};

defineProps({ name: { type: String, required: true }, size: { type: String, default: 'size-5' } });
</script>

<template>
    <svg class="shrink-0" :class="size" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path :d="paths[name]" />
    </svg>
</template>
