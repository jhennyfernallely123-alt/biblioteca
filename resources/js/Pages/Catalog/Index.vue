<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import Modal from '@/Components/Modal.vue';
import NavIcon from '@/Components/NavIcon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    books: { type: Object, required: true },
    stats: { type: Object, required: true },
    filters: { type: Object, default: () => ({ search: '', cover: 'all' }) },
    canManage: { type: Boolean, default: false },
});

const { t } = useI18n();
const deleting = ref(null);
const search = ref(props.filters.search ?? '');
const cover = ref(props.filters.cover ?? 'all');
let searchTimer = null;

const coverFilters = [
    { key: 'all', label: 'ui.catalog_filter_all' },
    { key: 'with', label: 'ui.catalog_filter_with_cover' },
    { key: 'without', label: 'ui.catalog_filter_without_cover' },
];

const statCards = computed(() => [
    {
        key: 'total',
        label: t('ui.catalog_stat_total'),
        icon: 'book',
        tone: 'bg-accent-soft text-accent',
    },
    {
        key: 'with_cover',
        label: t('ui.catalog_stat_with_cover'),
        icon: 'image',
        tone: 'bg-salvia/20 text-salvia',
    },
    {
        key: 'without_cover',
        label: t('ui.catalog_stat_without_cover'),
        icon: 'imageOff',
        tone: 'bg-dorado/15 text-dorado',
    },
]);

const filtersActive = computed(() => search.value.trim() !== '' || cover.value !== 'all');

function initial(title) {
    return (title ?? '').trim().charAt(0).toUpperCase() || '?';
}

function requestParams(page = null) {
    const params = {};

    if (search.value.trim() !== '') {
        params.search = search.value.trim();
    }

    if (cover.value !== 'all') {
        params.cover = cover.value;
    }

    if (page && page > 1) {
        params.page = page;
    }

    return params;
}

function applyFilters() {
    window.clearTimeout(searchTimer);
    searchTimer = null;

    router.get(route('catalog.index'), requestParams(), {
        preserveScroll: true,
        preserveState: true,
        replace: true,
    });
}

function queueSearch() {
    window.clearTimeout(searchTimer);
    searchTimer = window.setTimeout(applyFilters, 350);
}

function setCover(value) {
    if (cover.value === value) {
        return;
    }

    cover.value = value;
    applyFilters();
}

function clearSearch() {
    search.value = '';
    applyFilters();
}

function clearFilters() {
    search.value = '';
    cover.value = 'all';
    applyFilters();
}

function goPage(page) {
    router.get(route('catalog.index'), requestParams(page), {
        preserveScroll: true,
        preserveState: true,
    });
}

function confirmDelete(book) {
    deleting.value = book;
}

function destroy() {
    if (!deleting.value) {
        return;
    }

    router.delete(`/catalog/${deleting.value.id}`, {
        onFinish: () => {
            deleting.value = null;
        },
    });
}

const pagination = computed(() => {
    const current = props.books.current_page;
    const last = props.books.last_page;

    if (last <= 1) {
        return [];
    }

    const pages = [...new Set([1, last, current - 1, current, current + 1])]
        .filter((page) => page >= 1 && page <= last)
        .sort((a, b) => a - b);

    const items = [];
    let previous = 0;

    pages.forEach((page) => {
        if (previous && page - previous > 1) {
            items.push({ type: 'ellipsis', value: `gap-${page}` });
        }

        items.push({ type: 'page', value: page });
        previous = page;
    });

    return items;
});

watch(
    () => props.filters,
    (value) => {
        const nextSearch = value?.search ?? '';
        const nextCover = value?.cover ?? 'all';

        if (nextSearch !== search.value) {
            search.value = nextSearch;
        }

        if (nextCover !== cover.value) {
            cover.value = nextCover;
        }
    },
    { deep: true }
);

onBeforeUnmount(() => {
    window.clearTimeout(searchTimer);
});
</script>

<template>
    <Head :title="t('ui.catalog_heading')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-6xl space-y-5 pb-6">
            <header class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.28em] text-dorado">
                        {{ t('ui.catalog_admin_kicker') }}
                    </p>
                    <h1 class="mt-1 font-serif text-3xl text-heading sm:text-4xl">
                        {{ t('ui.catalog_heading') }}
                    </h1>
                    <p class="mt-1 max-w-2xl text-sm text-ink-muted">
                        {{ t('ui.catalog_admin_subtitle') }}
                    </p>
                </div>

                <Link
                    v-if="canManage"
                    href="/catalog/create"
                    class="inline-flex items-center gap-2 self-start rounded-pill bg-accent px-4 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong motion-reduce:transition-none lg:self-auto"
                >
                    <NavIcon name="plus" :size="16" />
                    {{ t('ui.catalog_add') }}
                </Link>
            </header>

            <section class="grid grid-cols-3 gap-2 sm:gap-4">
                <div
                    v-for="card in statCards"
                    :key="card.key"
                    class="rounded-boutique border border-edge/60 bg-surface p-3 shadow-boutique-soft sm:p-4"
                >
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl sm:h-10 sm:w-10" :class="card.tone">
                        <NavIcon :name="card.icon" :size="20" />
                    </span>
                    <p class="mt-2 font-serif text-2xl text-heading sm:mt-3 sm:text-3xl">{{ stats[card.key] }}</p>
                    <p class="text-[10px] leading-tight text-ink-muted sm:text-xs">{{ card.label }}</p>
                </div>
            </section>

            <section
                v-if="stats.total > 0"
                class="space-y-3 rounded-boutique border border-edge/60 bg-surface/60 p-3 shadow-boutique-soft sm:p-4"
            >
                <form class="relative" role="search" @submit.prevent="applyFilters">
                    <NavIcon
                        name="search"
                        :size="17"
                        class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-soft"
                    />
                    <input
                        v-model="search"
                        type="search"
                        :placeholder="t('ui.catalog_search_placeholder')"
                        :aria-label="t('ui.catalog_search_placeholder')"
                        class="w-full rounded-pill border border-edge bg-surface py-2.5 pl-11 pr-11 text-sm text-ink shadow-soft transition duration-200 placeholder:text-ink-soft focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25 motion-reduce:transition-none [&::-webkit-search-cancel-button]:appearance-none"
                        @input="queueSearch"
                        @keydown.enter.prevent="applyFilters"
                    >
                    <button
                        v-if="search !== ''"
                        type="button"
                        :aria-label="t('ui.catalog_clear_search')"
                        class="absolute right-2 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full text-ink-soft transition duration-200 hover:bg-surface-raised hover:text-accent motion-reduce:transition-none"
                        @click="clearSearch"
                    >
                        <NavIcon name="close" :size="15" />
                    </button>
                </form>

                <div class="flex flex-wrap items-center gap-2" role="group" :aria-label="t('ui.catalog_filter_cover')">
                    <button
                        v-for="filter in coverFilters"
                        :key="filter.key"
                        type="button"
                        class="rounded-pill border px-3 py-1.5 text-xs font-medium transition duration-200 motion-reduce:transition-none"
                        :class="
                            cover === filter.key
                                ? 'border-accent bg-accent text-on-accent'
                                : 'border-edge bg-surface text-ink-muted hover:border-accent hover:text-accent'
                        "
                        :aria-pressed="cover === filter.key"
                        @click="setCover(filter.key)"
                    >
                        {{ t(filter.label) }}
                    </button>

                    <button
                        v-if="filtersActive"
                        type="button"
                        class="ml-auto text-xs font-medium text-accent underline-offset-4 transition duration-200 hover:underline motion-reduce:transition-none"
                        @click="clearFilters"
                    >
                        {{ t('ui.catalog_clear_filters') }}
                    </button>
                </div>
            </section>

            <section
                v-if="stats.total === 0"
                class="rounded-boutique border border-dashed border-edge bg-surface/60 px-6 py-8 text-center sm:py-14"
            >
                <h2 class="font-serif text-2xl text-heading">{{ t('ui.catalog_empty_title') }}</h2>
                <p class="mx-auto mt-2 max-w-lg text-sm text-ink-muted">{{ t('ui.catalog_empty_help') }}</p>
            </section>

            <p
                v-else-if="books.data.length === 0"
                class="rounded-boutique border border-dashed border-edge bg-surface/60 px-6 py-10 text-center text-sm text-ink-muted"
            >
                {{ t('ui.catalog_filter_empty') }}
            </p>

            <div
                v-else
                class="grid grid-cols-1 gap-4 min-[480px]:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5"
            >
                <article
                    v-for="book in books.data"
                    :key="book.id"
                    class="group flex min-w-0 flex-col overflow-hidden rounded-boutique border border-edge/60 bg-surface shadow-boutique-soft transition duration-300 hover:-translate-y-1 hover:border-dorado/40 hover:shadow-boutique motion-reduce:transform-none motion-reduce:transition-none"
                >
                    <div class="relative aspect-[2/3] overflow-hidden bg-surface-sunken">
                        <img
                            v-if="book.cover_url"
                            :src="book.cover_url"
                            :alt="t('ui.cover_alt', { title: book.title })"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.02] motion-reduce:transform-none motion-reduce:transition-none"
                            loading="lazy"
                            decoding="async"
                        >
                        <div
                            v-else
                            class="flex h-full w-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-surface-raised via-surface to-surface-sunken px-4 text-center"
                        >
                            <span class="font-serif text-4xl text-dorado/70">{{ initial(book.title) }}</span>
                            <span class="text-[10px] font-medium uppercase tracking-[0.16em] text-ink-soft">
                                {{ t('ui.catalog_cover_missing') }}
                            </span>
                        </div>

                        <span
                            v-if="book.cover_url"
                            class="absolute left-2 top-2 inline-flex items-center gap-1 rounded-pill border border-salvia/40 bg-surface/90 px-2 py-0.5 text-[10px] font-medium text-salvia backdrop-blur-sm"
                        >
                            <NavIcon name="image" :size="12" />
                            {{ t('ui.catalog_cover_available') }}
                        </span>
                    </div>

                    <div class="flex flex-1 flex-col p-3.5 sm:p-4">
                        <h2 class="line-clamp-2 font-serif text-lg leading-tight text-heading">
                            {{ book.title }}
                        </h2>
                        <p class="mt-1 line-clamp-1 text-xs text-ink-muted">
                            {{ book.author || t('ui.unknown_author') }}
                        </p>

                        <dl class="mt-2.5 space-y-1 text-[11px] text-ink-muted">
                            <div class="flex min-w-0 gap-1.5">
                                <dt class="shrink-0 font-medium text-ink-soft">{{ t('ui.isbn') }}</dt>
                                <dd class="truncate">{{ book.isbn || t('ui.catalog_isbn_missing') }}</dd>
                            </div>
                            <div v-if="book.publisher || book.published_year" class="flex min-w-0 gap-1.5">
                                <dt class="shrink-0 font-medium text-ink-soft">{{ t('ui.publisher_placeholder') }}</dt>
                                <dd class="truncate">
                                    {{ [book.publisher, book.published_year].filter(Boolean).join(' · ') }}
                                </dd>
                            </div>
                        </dl>

                        <div v-if="canManage" class="mt-auto flex items-center gap-2 border-t border-edge/50 pt-3">
                            <Link
                                :href="`/catalog/${book.id}/edit`"
                                class="inline-flex min-w-0 flex-1 items-center justify-center gap-1.5 rounded-pill bg-accent px-3 py-2 text-xs font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong motion-reduce:transition-none"
                            >
                                <NavIcon :name="book.cover_url ? 'edit' : 'camera'" :size="13" />
                                <span class="truncate">
                                    {{ book.cover_url ? t('ui.catalog_edit') : t('ui.catalog_add_cover') }}
                                </span>
                            </Link>

                            <button
                                type="button"
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-danger/40 text-danger transition duration-200 hover:bg-danger/10 motion-reduce:transition-none"
                                :aria-label="t('ui.catalog_delete_title')"
                                :title="t('ui.catalog_delete_title')"
                                @click="confirmDelete(book)"
                            >
                                <NavIcon name="trash" :size="14" />
                            </button>
                        </div>
                    </div>
                </article>
            </div>

            <div v-if="books.data.length > 0" class="mt-6 space-y-3">
                <p v-if="books.from && books.to" class="text-center text-xs text-ink-muted">
                    {{ t('ui.catalog_showing', { from: books.from, to: books.to, count: books.total }) }}
                </p>

                <div v-if="pagination.length" class="flex flex-wrap items-center justify-center gap-1">
                    <button
                        type="button"
                        :disabled="books.current_page === 1"
                        class="flex h-9 w-9 items-center justify-center rounded-full border text-sm transition-colors motion-reduce:transition-none"
                        :class="
                            books.current_page === 1
                                ? 'cursor-not-allowed border-edge text-ink-muted opacity-40'
                                : 'border-accent text-accent hover:bg-accent-soft'
                        "
                        :aria-label="t('ui.catalog_prev')"
                        @click="goPage(books.current_page - 1)"
                    >
                        <NavIcon name="back" :size="15" />
                    </button>

                    <template v-for="(item, index) in pagination" :key="item.type === 'page' ? `page-${item.value}` : `gap-${index}`">
                        <span v-if="item.type === 'ellipsis'" class="px-1 text-sm text-ink-muted" aria-hidden="true">
                            …
                        </span>

                        <button
                            v-else
                            type="button"
                            :aria-current="item.value === books.current_page ? 'page' : undefined"
                            :aria-label="t('ui.catalog_page', { current: item.value, last: books.last_page })"
                            class="flex h-9 w-9 items-center justify-center rounded-full border text-sm font-medium transition-colors motion-reduce:transition-none"
                            :class="
                                item.value === books.current_page
                                    ? 'border-accent bg-accent text-on-accent shadow-glow-accent'
                                    : 'border-edge text-ink hover:border-accent hover:bg-surface-raised'
                            "
                            @click="goPage(item.value)"
                        >
                            {{ item.value }}
                        </button>
                    </template>

                    <button
                        type="button"
                        :disabled="books.current_page === books.last_page"
                        class="flex h-9 w-9 items-center justify-center rounded-full border text-sm transition-colors motion-reduce:transition-none"
                        :class="
                            books.current_page === books.last_page
                                ? 'cursor-not-allowed border-edge text-ink-muted opacity-40'
                                : 'border-accent text-accent hover:bg-accent-soft'
                        "
                        :aria-label="t('ui.catalog_next')"
                        @click="goPage(books.current_page + 1)"
                    >
                        <NavIcon name="arrow" :size="15" />
                    </button>
                </div>
            </div>
        </div>

        <Modal :show="deleting !== null" max-width="md" @close="deleting = null">
            <div class="p-6">
                <h2 class="font-serif text-lg">{{ t('ui.catalog_delete_title') }}</h2>
                <p class="mt-2 text-sm text-ink-muted">{{ t('ui.catalog_delete_confirm') }}</p>

                <div class="mt-4 flex justify-end gap-2">
                    <button
                        type="button"
                        class="rounded-pill border border-edge px-4 py-2 text-ink transition duration-200 hover:bg-surface-raised motion-reduce:transition-none"
                        @click="deleting = null"
                    >
                        {{ t('ui.cancel') }}
                    </button>
                    <button
                        type="button"
                        class="rounded-pill bg-accent px-4 py-2 text-on-accent transition duration-200 hover:bg-accent-strong motion-reduce:transition-none"
                        @click="destroy"
                    >
                        {{ t('ui.delete') }}
                    </button>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
