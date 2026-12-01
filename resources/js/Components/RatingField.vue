<script setup>
import { computed, ref } from 'vue';
import RatingLightbox from './RatingLightbox.vue';
import RatingStars from './RatingStars.vue';

const props = defineProps({
    modelValue: { type: [Number, String], default: 0 },
    kind: { type: String, default: 'star' },
    label: { type: String, default: '' },
    min: { type: Number, default: 0 },
    row: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue']);

const open = ref(false);
const value = computed(() => Number(props.modelValue ?? props.min));

function accept(next) {
    emit('update:modelValue', next);
    open.value = false;
}
</script>

<template>
    <div :class="row ? 'flex items-center justify-between gap-3' : 'flex items-center gap-2'" :data-rating-field="kind">
        <div :class="row ? 'min-w-0 space-y-1' : 'flex items-center gap-2'">
            <p v-if="row" class="text-xs text-ink-muted">{{ label }}</p>
            <span class="cursor-pointer [&_button]:pointer-events-none" @click="open = true">
                <RatingStars :model-value="value" :kind="kind" :label="label" />
            </span>
        </div>
        <button
            type="button"
            :data-rating-open="kind"
            :aria-label="`${label}: ${value.toFixed(1)}`"
            class="text-sm text-dorado transition-colors hover:text-accent"
            :class="row ? 'shrink-0 text-right tabular-nums' : ''"
            @click="open = true"
        >
            {{ value.toFixed(1) }}
        </button>
<RatingLightbox
    :show="open"
    :value="value"
    :min="min"
    :kind="kind"
    @close="open = false"
    @accept="accept"
/>
    </div>
</template>
