<script setup>
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import NavIcon from '@/Components/NavIcon.vue';
import ReviewCard from '@/Components/ReviewCard.vue';
import ReviewEmptyState from '@/Components/ReviewEmptyState.vue';
import ReviewFormModal from '@/Components/ReviewFormModal.vue';
import ReviewSidebar from '@/Components/ReviewSidebar.vue';
import ReviewsToolbar from '@/Components/ReviewsToolbar.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    reviews: { type: Array, default: () => [] },
    books: { type: Array, default: () => [] },
    genres: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({ q: '', sort: 'recent', genre: '', tab: 'all' }) },
    sidebar: { type: Object, default: () => ({ active_readers: [], trending: [], activity: [] }) },
});

const { t } = useI18n();
const page = usePage();
const currentUserId = computed(() => page.props.auth?.user?.id ?? null);

const query = ref(props.filters.q ?? '');
const sort = ref(props.filters.sort ?? 'recent');
const genre = ref(props.filters.genre ?? '');
const tab = ref(props.filters.tab ?? 'all');
const formOpen = ref(false);
const editing = ref(null);

const heading = computed(() => t({
    all: 'ui.reviews_heading_all',
    mine: 'ui.reviews_heading_mine',
    community: 'ui.reviews_heading_community',
}[tab.value] ?? 'ui.reviews_heading_all'));

const emptyMode = computed(() => {
    if ((props.filters.q ?? '').trim() && props.reviews.length === 0) return 'search';
    return ['mine', 'community'].includes(tab.value) ? tab.value : 'all';
});

function openCreate() {
    editing.value = null;
    formOpen.value = true;
}

function openEdit(review) {
    editing.value = review;
    formOpen.value = true;
}

function submit(payload) {
    const options = { preserveScroll: true, onSuccess: () => (formOpen.value = false) };
    if (editing.value) {
        router.patch(`/reviews/${editing.value.id}`, payload, options);
    } else {
        router.post('/reviews', payload, options);
    }
}

function remove(review) {
    if (!window.confirm(t('ui.reviews_delete_confirm'))) return;
    router.delete(`/reviews/${review.id}`, { preserveScroll: true });
}

function applyFilters() {
    router.get('/reviews', {
        q: query.value,
        sort: sort.value,
        genre: genre.value,
        tab: tab.value,
    }, { preserveState: true, preserveScroll: true });
}
</script>

<template>
    <Head :title="t('ui.reviews_title')" />

    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-6xl space-y-5">
            <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-[0.28em] text-dorado">{{ t('ui.reviews_kicker') }}</p>
                    <h1 class="mt-1 font-serif text-3xl text-heading sm:text-4xl">{{ t('ui.reviews_title') }}</h1>
                    <p class="mt-1 text-sm text-ink-muted">{{ t('ui.reviews_subtitle') }}</p>
                </div>

                <button type="button" data-review-write
                    class="inline-flex shrink-0 items-center justify-center gap-2 self-end rounded-pill bg-accent px-4 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong hover:shadow-boutique motion-reduce:transition-none"
                    @click="openCreate">
                    <NavIcon name="feather" :size="16" />
                    {{ t('ui.reviews_write') }}
                </button>
            </header>

            <ReviewsToolbar v-model:tab="tab" v-model:query="query" v-model:genre="genre" v-model:sort="sort"
                :genres="genres" @apply="applyFilters" />

            <div class="grid min-w-0 gap-5 lg:grid-cols-[minmax(0,7fr)_minmax(17rem,3fr)]">
                <section class="min-w-0 space-y-4" aria-labelledby="reviews-heading">
                    <div class="flex flex-wrap items-end justify-between gap-2">
                        <h2 id="reviews-heading" class="font-serif text-xl text-heading sm:text-2xl">{{ heading }}</h2>
                        <span class="text-xs tabular-nums text-ink-muted">
                            {{ t('ui.reviews_count', { count: reviews.length }) }}
                        </span>
                    </div>

                    <ReviewEmptyState v-if="reviews.length === 0" :mode="emptyMode" />

                    <div v-else class="space-y-4">
                        <ReviewCard v-for="review in reviews" :key="review.id" :review="review"
                            :current-user-id="currentUserId" @edit="openEdit" @delete="remove" />
                    </div>
                </section>

                <ReviewSidebar :sidebar="sidebar" />
            </div>
        </div>

        <ReviewFormModal :show="formOpen" :books="books" :review="editing" @close="formOpen = false"
            @submit="submit" />
    </AuthenticatedLayout>
</template>
