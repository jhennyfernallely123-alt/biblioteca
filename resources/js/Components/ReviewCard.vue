<script setup>
import ReviewStars from './ReviewStars.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    review: { type: Object, required: true },
    currentUserId: { type: Number, default: null },
});

const emit = defineEmits(['edit', 'delete']);
const { t } = useI18n();
</script>

<template>
    <article class="flex flex-col gap-3 rounded-card border border-edge bg-surface p-3" :data-review-id="review.id">
        <div class="flex gap-3">
            <img
                v-if="review.cover_url"
                :src="review.cover_url"
                :alt="review.book_title"
                class="h-28 w-20 shrink-0 rounded-control border border-edge object-cover"
                loading="lazy"
            >
            <div v-else class="flex h-28 w-20 shrink-0 items-center justify-center rounded-control border border-edge bg-surface-raised text-xs text-ink-muted">
                {{ t('ui.reviews_no_cover') }}
            </div>

            <div class="min-w-0 flex-1">
                <h3 class="font-serif text-base leading-tight text-tinta">{{ review.book_title }}</h3>
                <p class="text-xs text-ink-muted">{{ review.book_author }}</p>
                <ReviewStars :value="review.rating" class="mt-1" />
                <span class="ml-2 text-sm text-dorado">{{ Number(review.rating).toFixed(1) }}</span>
                <span v-if="review.book_genre" data-review-genre class="mt-1 inline-block rounded-full border border-edge bg-surface-raised px-2 py-0.5 text-xs text-ink">
                    {{ t(`ui.genre_${review.book_genre}`) }}
                </span>
            </div>
        </div>

        <p class="text-sm leading-relaxed text-ink">{{ review.body }}</p>

        <footer class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-edge/50 pt-2 text-xs text-ink-muted">
            <span>{{ t('ui.reviews_by', { name: review.author_name }) }}</span>
            <span v-if="review.user_id === currentUserId" class="flex gap-2">
                <button type="button" data-review-edit class="text-accent hover:underline" @click="emit('edit', review)">
                    {{ t('ui.reviews_edit') }}
                </button>
                <button type="button" data-review-delete class="text-danger hover:underline" @click="emit('delete', review)">
                    {{ t('ui.reviews_delete') }}
                </button>
            </span>
        </footer>
    </article>
</template>
