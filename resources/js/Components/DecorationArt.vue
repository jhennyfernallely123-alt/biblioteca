<script setup>
import { computed } from 'vue';
import { decorationAsset } from '@/decorations';

const props = defineProps({
    kind: { type: String, required: true },
    color: { type: String, default: 'cream' },
});

const imageSrc = computed(() => decorationAsset(props.kind));
</script>

<template>
    <img
        class="decoration-image h-full w-full object-contain"
        :src="imageSrc"
        alt=""
        loading="lazy"
        width="256"
        height="256"
    >
</template>
