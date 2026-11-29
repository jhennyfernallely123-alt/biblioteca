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
    <Modal :show="show" max-width="lg" @close="emit('close')">
        <form class="space-y-4 p-5" @submit.prevent="submit">
            <h2 class="font-serif text-xl text-accent">{{ title }}</h2>

            <label class="block text-sm text-ink">
                {{ t('ui.reviews_select_book') }}
                <select v-model="bookId" data-review-book class="mt-1 w-full rounded-control border border-edge bg-surface-raised px-3 py-2" required>
                    <option v-for="book in books" :key="book.id" :value="book.id">{{ book.title }} — {{ book.author }}</option>
                </select>
            </label>

            <div class="text-sm text-ink">
                <span class="block">{{ t('ui.reviews_rating') }}</span>
                <RatingField v-model="rating" kind="star" :label="t('ui.reviews_rating')" :min="1" />
            </div>

            <label class="block text-sm text-ink">
                {{ t('ui.reviews_body') }}
                <textarea v-model="body" data-review-body rows="4" maxlength="2000" required class="mt-1 w-full rounded-control border border-edge bg-surface-raised px-3 py-2" />
            </label>

            <div class="flex justify-end gap-2">
                <button type="button" class="rounded-control border border-edge px-4 py-2 text-ink-muted" @click="emit('close')">
                    {{ t('ui.reviews_cancel') }}
                </button>
                <button type="submit" data-review-submit class="rounded-control bg-accent px-4 py-2 text-on-accent">
                    {{ t('ui.reviews_save') }}
                </button>
            </div>
        </form>
    </Modal>
</template>
