<script setup>
import { computed, ref, watch } from 'vue';
import Modal from './Modal.vue';
import RatingField from './RatingField.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    show: { type: Boolean, default: false },
    books: { type: Array, default: () => [] },
    review: { type: Object, default: null },
});

const emit = defineEmits(['close', 'submit']);
const { t } = useI18n();

const bookId = ref(null);
const rating = ref(3.5);
const body = ref('');

watch(
    () => [props.show, props.review],
    () => {
        if (!props.show) return;
        bookId.value = props.review?.book_id ?? (props.books[0]?.id ?? null);
        rating.value = props.review?.rating ?? 3.5;
        body.value = props.review?.body ?? '';
    },
    { immediate: true }
);

const title = computed(() => (props.review ? t('ui.reviews_edit') : t('ui.reviews_write')));

function submit() {
    emit('submit', {
        book_id: bookId.value,
        rating: Number(rating.value),
        body: body.value,
    });
}
</script>

<template>
    <Modal :show="show" max-width="lg" panel-class="reviews-form-panel" @close="emit('close')">
        <form
            class="space-y-5 rounded-[22px] bg-gradient-to-br from-surface via-surface to-surface-raised p-5 sm:p-6"
            @submit.prevent="submit">
            <div class="flex items-center gap-3">
                <span
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent ring-1 ring-dorado/25">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.6" aria-hidden="true">
                        <path d="M20 4C12 5 6 10 5 18l-1 2 2-1c8-1 13-7 14-15Z" stroke-linejoin="round" />
                        <path d="M5 18C9 13 13 10 18 7" stroke-linecap="round" />
                    </svg>
                </span>
                <h2 class="font-serif text-xl text-heading">{{ title }}</h2>
            </div>

            <label class="block text-xs font-medium text-ink-muted">
                {{ t('ui.reviews_select_book') }}
                <select v-model="bookId" data-review-book
                    class="mt-1.5 w-full rounded-xl border border-edge/70 bg-surface-raised px-3.5 py-2.5 text-sm text-ink shadow-soft transition duration-200 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 motion-reduce:transition-none"
                    required>
                    <option v-for="book in books" :key="book.id" :value="book.id">{{ book.title }} — {{ book.author }}</option>
                </select>
            </label>

            <div class="text-xs font-medium text-ink-muted">
                <span class="block">{{ t('ui.reviews_rating') }}</span>
                <div class="mt-1.5 rounded-xl border border-edge/70 bg-surface-raised px-3.5 py-2.5">
                    <RatingField v-model="rating" kind="star" :label="t('ui.reviews_rating')" :min="1" />
                </div>
            </div>

            <label class="block text-xs font-medium text-ink-muted">
                {{ t('ui.reviews_body') }}
                <textarea v-model="body" data-review-body rows="5" maxlength="2000" required
                    class="mt-1.5 w-full resize-y rounded-xl border border-edge/70 bg-surface-raised px-3.5 py-2.5 text-sm text-ink shadow-soft transition duration-200 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 motion-reduce:transition-none" />
            </label>

            <div class="flex flex-col-reverse gap-2 border-t border-edge/50 pt-4 sm:flex-row sm:justify-end">
                <button type="button"
                    class="inline-flex items-center justify-center rounded-pill border border-edge bg-surface px-4 py-2.5 text-sm text-ink transition duration-200 hover:bg-surface-raised motion-reduce:transition-none"
                    @click="emit('close')">
                    {{ t('ui.reviews_cancel') }}
                </button>
                <button type="submit" data-review-submit
                    class="inline-flex items-center justify-center gap-2 rounded-pill bg-accent px-4 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong hover:shadow-boutique motion-reduce:transition-none">
                    {{ t('ui.reviews_save') }}
                </button>
            </div>
        </form>
    </Modal>
</template>

<style>
.reviews-form-panel.reviews-form-panel {
    border-radius: 22px;
    border-color: color-mix(in srgb, var(--color-dorado) 35%, transparent);
    background: transparent;
}
</style>
