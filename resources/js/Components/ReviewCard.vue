<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import ReviewStars from './ReviewStars.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    review: { type: Object, required: true },
    currentUserId: { type: Number, default: null },
});

const emit = defineEmits(['edit', 'delete']);
const { t } = useI18n();
const page = usePage();

const isOwn = computed(() => props.review.user_id === props.currentUserId);
const authorInitial = computed(() => (props.review.author_name?.trim()?.charAt(0) ?? '?').toUpperCase());
const publishedOn = computed(() => {
    if (!props.review.created_at) return '';

    const date = new Date(props.review.created_at);
    if (Number.isNaN(date.getTime())) return '';

    return new Intl.DateTimeFormat(page.props.locale ?? 'es', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    }).format(date);
});
</script>

<template>
    <article
        class="group relative flex min-w-0 flex-col gap-4 rounded-boutique border border-edge/60 bg-gradient-to-br from-surface via-surface to-surface-raised p-4 shadow-boutique-soft transition duration-200 hover:-translate-y-0.5 hover:border-dorado/35 hover:shadow-boutique motion-reduce:transform-none motion-reduce:transition-none sm:p-5"
        :data-review-id="review.id">
        <header class="flex min-w-0 items-start gap-3">
            <span
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent-soft font-serif text-lg font-semibold text-accent ring-1 ring-dorado/25"
                aria-hidden="true">
                {{ authorInitial }}
            </span>

            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold text-ink">{{ review.author_name }}</p>
                <p v-if="publishedOn" class="mt-0.5 text-[11px] text-ink-muted">
                    {{ t('ui.reviews_published_on', { date: publishedOn }) }}
                </p>
            </div>

            <div v-if="isOwn" class="flex shrink-0 items-center gap-1" role="group"
                :aria-label="t('ui.reviews_actions')">
                <button type="button" data-review-edit
                    class="flex h-8 w-8 items-center justify-center rounded-pill border border-edge/60 bg-surface/70 text-ink-muted transition duration-200 hover:border-accent/50 hover:text-accent motion-reduce:transition-none"
                    :aria-label="t('ui.reviews_edit')" :title="t('ui.reviews_edit')" @click="emit('edit', review)">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        aria-hidden="true">
                        <path d="M4 20h4L18 10l-4-4L4 16v4Z" stroke-linejoin="round" />
                        <path d="M13 7l4 4" stroke-linecap="round" />
                    </svg>
                </button>
                <button type="button" data-review-delete
                    class="flex h-8 w-8 items-center justify-center rounded-pill border border-edge/60 bg-surface/70 text-ink-muted transition duration-200 hover:border-danger/50 hover:text-danger motion-reduce:transition-none"
                    :aria-label="t('ui.reviews_delete')" :title="t('ui.reviews_delete')" @click="emit('delete', review)">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                        aria-hidden="true">
                        <path d="M4 7h16M9 7V5h6v2M6 7l1 13h10l1-13M10 11v5M14 11v5" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
        </header>

        <div class="flex min-w-0 gap-4">
            <img v-if="review.cover_url" :src="review.cover_url" :alt="review.book_title"
                class="h-[8.5rem] w-24 shrink-0 rounded-xl border border-edge/60 object-cover shadow-cover"
                loading="lazy" decoding="async">
            <div v-else
                class="flex h-[8.5rem] w-24 shrink-0 flex-col items-center justify-center gap-1 rounded-xl border border-edge/60 bg-surface-sunken px-2 text-center text-[10px] text-ink-muted">
                <svg class="h-6 w-6 text-dorado/70" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.5" aria-hidden="true">
                    <path d="M5 4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3V4Z" stroke-linejoin="round" />
                    <path d="M5 17a3 3 0 0 1 3-3h11" stroke-linejoin="round" />
                </svg>
                {{ t('ui.reviews_no_cover') }}
            </div>

            <div class="min-w-0 flex-1">
                <h3 class="font-serif text-xl leading-tight text-heading">{{ review.book_title }}</h3>
                <p class="mt-0.5 text-sm text-ink-muted">{{ review.book_author }}</p>

                <div class="mt-3 flex flex-wrap items-center gap-x-2 gap-y-1.5">
                    <ReviewStars :value="review.rating" />
                    <span class="text-sm font-medium tabular-nums text-dorado">{{ Number(review.rating).toFixed(1) }}</span>
                    <span v-if="review.book_genre" data-review-genre
                        class="rounded-pill border border-dorado/25 bg-dorado/10 px-2.5 py-1 text-[10px] font-medium uppercase tracking-[0.1em] text-ink">
                        {{ t(`ui.genre_${review.book_genre}`) }}
                    </span>
                </div>
            </div>
        </div>

        <p class="whitespace-pre-line break-words border-t border-edge/50 pt-3 text-sm leading-relaxed text-ink">
            {{ review.body }}
        </p>
    </article>
</template>
