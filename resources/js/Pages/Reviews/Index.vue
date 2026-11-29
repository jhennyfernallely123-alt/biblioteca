<script setup>
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ReviewCard from '@/Components/ReviewCard.vue';
import ReviewFormModal from '@/Components/ReviewFormModal.vue';
import ReviewSidebar from '@/Components/ReviewSidebar.vue';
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

function openCreate() { editing.value = null; formOpen.value = true; }
function openEdit(review) { editing.value = review; formOpen.value = true; }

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
    router.get('/reviews', { q: query.value, sort: sort.value, genre: genre.value, tab: tab.value }, { preserveState: true });
}
</script>

<template>
    <Head :title="t('ui.reviews_title')" />

    <AuthenticatedLayout>
        <header class="mb-6">
            <h1 class="font-serif text-3xl text-accent">{{ t('ui.reviews_title') }}</h1>
            <p class="text-sm text-ink-muted">{{ t('ui.reviews_subtitle') }}</p>
        </header>

        <div class="mb-6 flex flex-wrap gap-2">
            <button v-for="option in ['all','mine','community']" :key="option" :data-review-tab="option" :aria-pressed="tab === option" class="rounded-full border px-4 py-2 text-sm font-medium transition-colors" :class="tab === option ? 'border-secondary bg-secondary text-crema' : 'border-edge bg-surface text-ink-muted hover:text-ink'" @click="tab = option; applyFilters()">
                {{ t(`ui.reviews_tab_${option}`) }}
            </button>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                <div class="flex flex-wrap gap-2">
                    <input v-model="query" data-review-search type="search" :placeholder="t('ui.reviews_search')" class="min-w-40 flex-1 rounded-control border border-edge bg-surface px-3 py-2 text-sm" @keyup.enter="applyFilters">
                    <select v-model="genre" data-review-genre-filter class="rounded-control border border-edge bg-surface px-3 py-2 text-sm" @change="applyFilters">
                        <option value="">{{ t('ui.reviews_genre') }}</option>
                        <option v-for="g in genres" :key="g" :value="g">{{ t(`ui.genre_${g}`) }}</option>
                    </select>
                    <select v-model="sort" data-review-sort class="rounded-control border border-edge bg-surface px-3 py-2 text-sm" @change="applyFilters">
                        <option value="recent">{{ t('ui.reviews_sort_recent') }}</option>
                        <option value="top">{{ t('ui.reviews_sort_top') }}</option>
                    </select>
                    <button type="button" data-review-write class="rounded-control bg-accent px-4 py-2 text-sm text-on-accent" @click="openCreate">{{ t('ui.reviews_write') }}</button>
                </div>

                <p v-if="reviews.length === 0" class="py-12 text-center text-ink-muted">{{ t('ui.reviews_empty') }}</p>
                <div v-else class="grid gap-4 sm:grid-cols-2">
                    <ReviewCard v-for="review in reviews" :key="review.id" :review="review" :current-user-id="currentUserId" @edit="openEdit" @delete="remove" />
                </div>
            </div>

            <ReviewSidebar :sidebar="sidebar" />
        </div>

        <ReviewFormModal :show="formOpen" :books="books" :review="editing" @close="formOpen = false" @submit="submit" />
    </AuthenticatedLayout>
</template>
