<script setup>
const props = defineProps({
    value: { type: Number, default: 0 },
    size: { type: Number, default: 16 },
});

const PATH = 'M10 1.8l2.4 5 5.5.8-4 3.9.9 5.5L10 14.4 5.2 17l.9-5.5-4-3.9 5.5-.8z';

function fill(index) {
    return Math.min(1, Math.max(0, props.value - (index - 1)));
}
</script>

<template>
    <span class="inline-flex gap-0.5" role="img" :aria-label="`${value} / 5`">
        <span v-for="index in 5" :key="index" class="relative inline-block" :style="{ width: `${size}px`, height: `${size}px` }">
            <svg class="absolute inset-0 text-edge" :width="size" :height="size" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path :d="PATH" />
            </svg>
            <svg
                v-if="fill(index) > 0"
                class="absolute inset-0 text-dorado"
                :style="fill(index) < 1 ? 'clip-path: inset(0 50% 0 0)' : ''"
                :width="size" :height="size" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"
            >
                <path :d="PATH" />
            </svg>
        </span>
    </span>
</template>
