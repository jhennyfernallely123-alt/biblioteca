<script setup>
import { computed } from 'vue';

const props = defineProps({
    name: { type: String, required: true },
    size: { type: Number, default: 20 },
    filled: { type: Boolean, default: false },
});

const icons = {
    search: ['M10.5 4a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13z', 'M20 20l-4.5-4.5'],
    bag: ['M6 8h12l1 12H5z', 'M9 8V6a3 3 0 0 1 6 0v2'],
    shield: ['M12 3l7 3v6c0 4.4-3 7.6-7 9-4-1.4-7-4.6-7-9V6z', 'M9 12l2 2 4-4'],
    plus: ['M12 5v14', 'M5 12h14'],
    arrow: ['M5 12h14', 'M13 6l6 6-6 6'],
    heart: ['M12 20s-7-4.5-7-9.5A3.5 3.5 0 0 1 12 7a3.5 3.5 0 0 1 7 3.5C19 15.5 12 20 12 20z'],
    back: ['M19 12H5', 'M11 18l-6-6 6-6'],
    package: ['M4 8l8-4 8 4v8l-8 4-8-4z', 'M4 8l8 4 8-4', 'M12 12v8'],
    gift: ['M4 9h16v11H4z', 'M12 9v11', 'M4 9l2-4h12l2 4', 'M9 5l3 4 3-4'],
    edit: ['M4 20h4l10-10-4-4L4 16z', 'M14 6l4 4'],
    store: ['M4 10l2-6h12l2 6', 'M4 10v10h16V10', 'M9 20v-6h6v6'],
    sparkle: ['M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z'],
    grid: ['M4 4h6v6H4z', 'M14 4h6v6h-6z', 'M4 14h6v6H4z', 'M14 14h6v6h-6z'],
};

const paths = computed(() => icons[props.name] ?? icons.sparkle);
</script>

<template>
    <svg :width="size" :height="size" viewBox="0 0 24 24" :fill="filled ? 'currentColor' : 'none'" stroke="currentColor"
        stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path v-for="(path, index) in paths" :key="index" :d="path" />
    </svg>
</template>
