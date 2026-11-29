<script setup>
import { computed } from 'vue';

const props = defineProps({
    slug: { type: String, default: '' },
    size: { type: Number, default: 24 },
});

const icons = {
    'marcadores-y-resaltadores': ['M9 15l6-6 3 3-6 6H9v-3z', 'M4 20h16'],
    'post-its-y-notas-adhesivas': ['M5 4h9l5 5v11H5z', 'M14 4v5h5', 'M9 13h6', 'M9 16h4'],
    miniagendas: ['M6 3h12v18H6z', 'M9 3v18', 'M13 8h3', 'M13 12h3'],
    lapiceros: ['M4 20l4-1 10-10-3-3L5 16l-1 4z', 'M14 6l3 3'],
    'separadores-o-marcadores-de-paginas': ['M7 3h10v18l-5-4-5 4z'],
    stickers: ['M12 3l2.6 5.5 6 .8-4.4 4.2 1.1 6L12 16.8 6.7 19.5l1.1-6L3.4 9.3l6-.8z'],
    'combos-literarios': ['M4 8h16v12H4z', 'M12 8v12', 'M4 8l2-4h12l2 4', 'M9 4l3 4 3-4'],
    default: ['M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
};

const paths = computed(() => icons[props.slug] ?? icons.default);
</script>

<template>
    <svg :width="size" :height="size" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path v-for="(path, index) in paths" :key="index" :d="path" />
    </svg>
</template>
