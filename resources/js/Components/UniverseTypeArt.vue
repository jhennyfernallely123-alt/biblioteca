<script setup>
import { computed } from 'vue';

const props = defineProps({
    type: { type: String, default: 'other' },
});

const COUNT_BY_TYPE = {
    bilogy: 2,
    trilogy: 3,
    tetralogy: 4,
    saga: 5,
    series: 5,
    other: 3,
};

const count = computed(() => COUNT_BY_TYPE[props.type] ?? 3);
const startX = computed(() => (72 - (count.value * 12 - 3)) / 2);

function x(index) {
    return startX.value + index * 12;
}

function height(index) {
    return [30, 34, 28, 33, 31][index % 5];
}
</script>

<template>
    <svg viewBox="0 0 72 54" fill="none" class="h-10 w-14" aria-hidden="true">
        <g v-for="index in count" :key="index">
            <rect :x="x(index - 1)" :y="40 - height(index - 1)" width="9" :height="height(index - 1)" rx="2"
                fill="currentColor" :opacity="0.35 + (index - 1) * 0.12" />
            <path :d="`M ${x(index - 1) + 3} ${44 - height(index - 1)} v ${height(index - 1) - 8}`"
                stroke="white" stroke-opacity="0.35" stroke-width="1" stroke-linecap="round" />
        </g>

        <template v-if="type === 'saga' || type === 'series'">
            <path d="M61 5l1.3 3.2 3.2 1.3-3.2 1.3L61 14l-1.3-3.2L56.5 9.5l3.2-1.3z"
                fill="currentColor" opacity="0.55" />
            <path d="M6 9l.9 2.3L9.2 12l-2.3.9L6 15l-.9-2.1L2.8 12l2.3-.7z"
                fill="currentColor" opacity="0.4" />
        </template>
    </svg>
</template>
