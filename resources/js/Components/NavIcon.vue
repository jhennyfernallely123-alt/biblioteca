<script setup>
import { computed } from 'vue';

const props = defineProps({
    name: { type: String, required: true },
    size: { type: Number, default: 20 },
});

const icons = {
    library: ['M12 6c-2-2-5-2-8-1v13c3-1 6-1 8 1', 'M12 6c2-2 5-2 8-1v13c-3-1-6-1-8 1', 'M12 6v14'],
    shelves: ['M4 5h16v14H4z', 'M8 5v14', 'M12 5v14', 'M16 5v14'],
    universes: ['M12 3l2.2 6.2L20 11l-5.8 1.8L12 19l-2.2-6.2L4 11l5.8-1.8z'],
    album: ['M5 4h14v16H5z', 'M8 8h8', 'M8 12h8', 'M8 16h5'],
    reviews: ['M12 3l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.8 6.1 21l1.2-6.5L2.5 9.9 9.1 9 12 3z'],
    bag: ['M6 8h12l1 12H5z', 'M9 8V6a3 3 0 0 1 6 0v2'],
    catalog: ['M4 6h16', 'M4 12h16', 'M4 18h16'],
    vending: ['M6 3h12v18H6z', 'M9 7h6', 'M9 11h6', 'M9 15h2', 'M15 17h.01'],
    decorations: ['M12 4l1.6 4.4L18 10l-4.4 1.6L12 16l-1.6-4.4L6 10l4.4-1.6z', 'M18 16l.8 2.2L21 19l-2.2.8L18 22l-.8-2.2L15 19l2.2-.8z'],
    store: ['M4 10l2-6h12l2 6', 'M4 10v10h16V10', 'M9 20v-6h6v6'],
    settings: ['M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z', 'M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a2 2 0 0 0-1.82-.33 1 1 0 0 0-1 1.51V21a1 1 0 1 1-4 0v-.09A1 1 0 0 0 9 19.4a1 1 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1 1 0 0 0 .33-1.82 1 1 0 0 0-1.51-1H3a1 1 0 1 1 0-4h.09A1 1 0 0 0 4.6 9a1 1 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1 1 0 0 0 1.82.33H9a1 1 0 0 0 1-1.51V3a1 1 0 1 1 4 0v.09a1 1 0 0 0 1 1.51 1 1 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1 1 0 0 0-.33 1.82V9a1 1 0 0 0 1.51 1H21a1 1 0 1 1 0 4h-.09A1 1 0 0 0 19.4 15z'],
    logout: ['M15 12H4', 'M8 8l-4 4 4 4', 'M12 4h7v16h-7'],
    collapse: ['M15 6l-6 6 6 6'],
    expand: ['M9 6l6 6-6 6'],
    down: ['M6 9l6 6 6-6'],
    up: ['M18 15l-6-6-6 6'],
    dots: ['M12 5h.01', 'M12 12h.01', 'M12 19h.01'],
    edit: ['M4 20h4l10-10-4-4L4 16z', 'M14 6l4 4'],
    camera: ['M4 8h3l1.5-2h7L17 8h3v10H4z', 'M12 11a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z'],
    feather: ['M20 4c-5 0-9 3-11 7l-3 3 2 2 3-3c4-2 7-6 7-9z', 'M5 19l4-4'],
    trash: ['M4 7h16', 'M9 7V5h6v2', 'M6 7l1 13h10l1-13', 'M10 11v5', 'M14 11v5'],
    menu: ['M4 7h16', 'M4 12h16', 'M4 17h16'],
    close: ['M6 6l12 12', 'M18 6L6 18'],
    book: ['M5 4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3z', 'M5 17a3 3 0 0 1 3-3h11'],
    image: ['M4 5h16v14H4z', 'M4 15l4-4 3 3 4-5 5 6', 'M9 9h.01'],
    imageOff: ['M4 5h16v14H4z', 'M4 15l4-4 3 3 4-5 5 6', 'M9 9h.01', 'M3 3l18 18'],
    bookmark: ['M7 3h10v18l-5-4-5 4z'],
    reading: ['M12 6c-2-2-4.5-2-7-1v12c2.5-1 5-1 7 1', 'M12 6c2-2 4.5-2 7-1v12c-2.5-1-5-1-7 1', 'M12 6v13'],
    check: ['M5 12l5 5L20 7'],
    plus: ['M12 5v14', 'M5 12h14'],
    arrow: ['M5 12h14', 'M13 6l6 6-6 6'],
    back: ['M19 12H5', 'M11 18l-6-6 6-6'],
    search: ['M10.5 4a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13z', 'M20 20l-4.5-4.5'],
    sun: ['M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z', 'M12 2v2', 'M12 20v2', 'M4.9 4.9l1.4 1.4', 'M17.7 17.7l1.4 1.4', 'M2 12h2', 'M20 12h2', 'M4.9 19.1l1.4-1.4', 'M17.7 6.3l1.4-1.4'],
    moon: ['M20 14.5A8 8 0 1 1 9.5 4 6.5 6.5 0 0 0 20 14.5z'],
};

const paths = computed(() => icons[props.name] ?? icons.sparkle ?? ['M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z']);
</script>

<template>
    <svg :width="size" :height="size" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path v-for="(path, index) in paths" :key="index" :d="path" />
    </svg>
</template>
