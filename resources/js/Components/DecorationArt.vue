<script setup>
import { computed } from 'vue';

const props = defineProps({
    kind: { type: String, required: true },
    color: { type: String, default: 'cream' },
});

const imageSrc = computed(() => `/assets/decorations/${props.kind}.png`);
</script>

<template>
    <img
        class="decoration-image object-contain"
        :src="imageSrc"
        alt=""
        loading="lazy"
        width="256"
        height="256"
    >
</template>
