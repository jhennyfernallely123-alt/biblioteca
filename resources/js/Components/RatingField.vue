<script setup>
import { computed, ref } from 'vue';
import RatingLightbox from './RatingLightbox.vue';
import RatingStars from './RatingStars.vue';

const props = defineProps({
    modelValue: { type: [Number, String], default: 0 },
    kind: { type: String, default: 'star' },
    label: { type: String, default: '' },
    min: { type: Number, default: 0 },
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
    <div class="flex items-center gap-2" :data-rating-field="kind">
        <span class="cursor-pointer [&_button]:pointer-events-none" @click="open = true">
            <RatingStars :model-value="value" :kind="kind" :label="label" />
        </span>
        <button
            type="button"
            :data-rating-open="kind"
            :aria-label="`${label}: ${value.toFixed(1)}`"
            class="text-sm text-dorado transition-colors hover:text-accent"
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
