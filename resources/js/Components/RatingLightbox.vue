<script setup>
import { computed, ref, watch } from 'vue';
import { useI18n } from '@/i18n';
import { RATING_ACTIVE, RATING_INACTIVE, ratingShapes, ratingFill, ratingClip } from './ratingArt.js';

const props = defineProps({
    show: { type: Boolean, default: false },
    value: { type: Number, default: 3.5 },
    min: { type: Number, default: 0 },
    kind: { type: String, default: 'star' },
});

const emit = defineEmits(['close', 'accept']);
const { t } = useI18n();

const draft = ref(props.value);
const shapes = computed(() => ratingShapes(props.kind));
const activeClass = computed(() => RATING_ACTIVE[props.kind] ?? RATING_ACTIVE.star);
const inactiveClass = computed(() => RATING_INACTIVE[props.kind] ?? RATING_INACTIVE.star);

function fill(index) {
    return ratingFill(draft.value, index);
}

function clip(index) {
    return ratingClip(fill(index));
}

function choose(index, half) {
    const value = half === 'left' ? index - 0.5 : index;
    draft.value = Math.max(props.min, Math.min(5, value));
}

watch(
    () => props.show,
    (open) => {
        if (open) {
            draft.value = props.value;
        }
    },
    { immediate: true }
);
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-[60] flex items-center justify-center bg-ink/50 p-4 backdrop-blur-sm"
        data-rating-lightbox
        @click.self="emit('close')"
    >
        <div class="w-full max-w-xs rounded-modal border border-edge bg-surface p-5 shadow-modal">
            <h2 class="mb-4 text-center font-serif text-lg text-accent">{{ t('ui.reviews_rating') }}</h2>

            <div class="mb-3 flex justify-center gap-1">
                <span v-for="index in 5" :key="index" class="relative inline-block h-12 w-12" :data-rating-star="index">
                    <svg class="absolute inset-0 h-12 w-12" :class="inactiveClass" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <template v-for="(shape, shapeIndex) in shapes" :key="shapeIndex">
                            <circle v-if="shape.circle" v-bind="shape.circle" />
                            <path v-else :d="shape.d" :fill="shape.stroke ? 'none' : undefined" :stroke="shape.stroke ? 'currentColor' : undefined" :stroke-width="shape.stroke ? 1.3 : undefined" stroke-linecap="round" />
                        </template>
                    </svg>
                    <svg
                        v-if="fill(index) > 0"
                        class="absolute inset-0 h-12 w-12"
                        :class="activeClass"
                        :style="clip(index)"
                        viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"
                    >
                        <template v-for="(shape, shapeIndex) in shapes" :key="shapeIndex">
                            <circle v-if="shape.circle" v-bind="shape.circle" />
                            <path v-else :d="shape.d" :fill="shape.stroke ? 'none' : undefined" :stroke="shape.stroke ? 'currentColor' : undefined" :stroke-width="shape.stroke ? 1.3 : undefined" stroke-linecap="round" />
                        </template>
                    </svg>
                    <button type="button" class="absolute inset-y-0 left-0 w-1/2" :aria-label="`${index - 0.5}`" @click="choose(index, 'left')" />
                    <button type="button" class="absolute inset-y-0 right-0 w-1/2" :aria-label="`${index}`" @click="choose(index, 'right')" />
                </span>
            </div>

            <div class="mb-4 flex items-center justify-center gap-2">
                <button type="button" data-rating-minus class="h-9 w-9 rounded-control border border-edge text-ink" @click="draft = Math.max(props.min, Math.round((draft - 0.1) * 10) / 10)">−</button>
                <input v-model.number="draft" data-rating-input type="number" :min="props.min" max="5" step="0.1" class="w-20 rounded-control border border-edge bg-surface-raised px-2 py-1 text-center text-dorado" @input="draft = Math.min(5, Math.max(props.min, Math.round(Number(draft) * 10) / 10 || props.min))">
                <button type="button" data-rating-plus class="h-9 w-9 rounded-control border border-edge text-ink" @click="draft = Math.min(5, Math.round((draft + 0.1) * 10) / 10)">+</button>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" data-rating-cancel class="rounded-control border border-edge px-4 py-2 text-ink-muted" @click="emit('close')">
                    {{ t('ui.reviews_cancel') }}
                </button>
                <button type="button" data-rating-accept class="rounded-control bg-accent px-4 py-2 text-on-accent" @click="emit('accept', draft)">
                    {{ t('ui.reviews_accept') }}
                </button>
            </div>
        </div>
    </div>
</template>
