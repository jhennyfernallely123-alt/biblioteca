<script setup>
import { onUnmounted, ref } from 'vue';

const props = defineProps({
    images: { type: Array, default: () => [] },
    alt: { type: String, default: '' },
});

const index = ref(0);
let timer = null;

function prefersReducedMotion() {
    return typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
}

function start() {
    if (props.images.length <= 1 || timer || prefersReducedMotion()) return;
    timer = setInterval(() => {
        index.value = (index.value + 1) % props.images.length;
    }, 1500);
}

function stop() {
    if (timer) {
        clearInterval(timer);
        timer = null;
    }
    index.value = 0;
}

function goTo(next) {
    index.value = next;
}

onUnmounted(stop);
</script>

<template>
    <div class="group/carousel relative h-full w-full overflow-hidden" @mouseenter="start" @mouseleave="stop">
        <img v-if="images.length" :src="images[index]" :alt="alt"
            class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover/carousel:scale-105 motion-reduce:transform-none">
        <div v-if="images.length > 1" class="absolute inset-x-0 bottom-2 flex justify-center gap-1.5">
            <button v-for="(image, dot) in images" :key="dot" type="button" data-carousel-dot
                class="h-1.5 rounded-pill shadow-soft transition-all duration-300"
                :class="dot === index ? 'w-4 bg-accent' : 'w-1.5 bg-surface/70'"
                :aria-label="`${alt} ${dot + 1}`" @click.stop="goTo(dot)"></button>
        </div>
    </div>
</template>
