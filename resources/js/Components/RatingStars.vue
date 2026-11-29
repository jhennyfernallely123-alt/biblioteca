<script setup>
import { computed } from 'vue';
import { RATING_ACTIVE, RATING_INACTIVE, ratingShapes, ratingFill, ratingClip } from './ratingArt.js';

const props = defineProps({
    modelValue: { type: Number, default: 0 },
    editable: { type: Boolean, default: false },
    kind: { type: String, default: 'star' },
    label: { type: String, default: '' },
});

const emit = defineEmits(['update:modelValue']);

const values = computed(() => [1, 2, 3, 4, 5]);
const shapes = computed(() => ratingShapes(props.kind));
const activeClass = computed(() => RATING_ACTIVE[props.kind] ?? RATING_ACTIVE.star);
const inactiveClass = computed(() => RATING_INACTIVE[props.kind] ?? RATING_INACTIVE.star);

function fill(value) {
    return ratingFill(props.modelValue, value);
}

function clip(value) {
    return ratingClip(fill(value));
}

function select(value) {
    if (props.editable) {
        emit('update:modelValue', value);
    }
}
</script>

<template>
    <div class="flex gap-1" role="group" :aria-label="label">
        <button
            v-for="value in values"
            :key="value"
            type="button"
            class="relative leading-none transition-colors disabled:cursor-default"
            :disabled="!editable"
            :data-star="kind === 'star' ? '' : undefined"
            :data-rating="kind"
            :data-value="value"
            :aria-label="`${label} ${value}`"
            :title="`${label} ${value}`"
            @click="select(value)"
        >
            <span class="relative inline-block h-4 w-4">
                <svg class="absolute inset-0 h-4 w-4" :class="inactiveClass" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <template v-for="(shape, index) in shapes" :key="index">
                        <circle v-if="shape.circle" v-bind="shape.circle" />
                        <path v-else :d="shape.d" :fill="shape.stroke ? 'none' : undefined" :stroke="shape.stroke ? 'currentColor' : undefined" :stroke-width="shape.stroke ? 1.3 : undefined" stroke-linecap="round" />
                    </template>
                </svg>
                <svg
                    v-if="fill(value) > 0"
                    class="absolute inset-0 h-4 w-4"
                    :class="activeClass"
                    :style="clip(value)"
                    viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"
                >
                    <template v-for="(shape, index) in shapes" :key="index">
                        <circle v-if="shape.circle" v-bind="shape.circle" />
                        <path v-else :d="shape.d" :fill="shape.stroke ? 'none' : undefined" :stroke="shape.stroke ? 'currentColor' : undefined" :stroke-width="shape.stroke ? 1.3 : undefined" stroke-linecap="round" />
                    </template>
                </svg>
            </span>
        </button>
    </div>
</template>
