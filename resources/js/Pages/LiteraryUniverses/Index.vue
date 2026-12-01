<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import NavIcon from '@/Components/NavIcon.vue';
import UniverseBookTile from '@/Components/UniverseBookTile.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    universes: { type: Array, required: true },
    canManage: { type: Boolean, default: false },
});

const { t } = useI18n();

const search = ref('');
const activeType = ref('all');
const expandedId = ref(null);
const deleting = ref(null);
const addingBookId = ref(null);

const TYPE_TONES = {
    bilogy: 'bg-gradient-to-br from-accent-soft/80 via-surface to-surface-raised',
    trilogy: 'bg-gradient-to-br from-tertiary/10 via-surface to-surface-raised',
    tetralogy: 'bg-gradient-to-br from-malva/10 via-surface to-surface-raised',
    saga: 'bg-gradient-to-br from-salvia/15 via-surface to-surface-raised',
    series: 'bg-gradient-to-br from-dorado/25 via-surface to-laton/15',
    other: 'bg-gradient-to-br from-surface-raised via-surface to-surface-sunken',
};

const TYPE_BADGES = {
    bilogy: 'bg-accent-soft text-accent',
    trilogy: 'bg-tertiary/10 text-tertiary',
    tetralogy: 'bg-malva/10 text-malva',
    saga: 'bg-salvia/20 text-salvia',
    series: 'bg-dorado/15 text-dorado',
    other: 'bg-surface-sunken text-ink-muted',
};

const TYPE_ICONS = {
    bilogy: 'book',
    trilogy: 'universes',
    tetralogy: 'library',
    saga: 'shelves',
    series: 'album',
    other: 'universes',
};

function authorsFor(universe) {
    return [...new Set((universe.books ?? []).map((book) => book.author).filter(Boolean))].join(', ');
}

const types = computed(() => {
    const seen = new Map();

    props.universes.forEach((universe) => {
        if (universe.type && !seen.has(universe.type)) {
            seen.set(universe.type, universe.type_label);
        }
    });

    return Array.from(seen, ([key, label]) => ({ key, label }));
});

const filtered = computed(() => {
    const query = search.value.trim().toLowerCase();

    return props.universes.filter((universe) => {
        const matchesType = activeType.value === 'all' || universe.type === activeType.value;
        const haystack = `${universe.name} ${universe.description ?? ''} ${authorsFor(universe)} ${(universe.books ?? []).map((book) => book.title).join(' ')}`.toLowerCase();

        return matchesType && (!query || haystack.includes(query));
    });
});

function toggle(id) {
    expandedId.value = expandedId.value === id ? null : id;
}

function addToLibrary(universe, book) {
    if (addingBookId.value !== null) {
        return;
    }

    addingBookId.value = book.id;

    router.post(`/universes/${universe.id}/books/${book.id}/add-to-library`, {}, {
        preserveScroll: true,
        onFinish: () => {
            addingBookId.value = null;
        },
    });
}

function confirmDelete(universe) {
    deleting.value = universe;
}

function destroy() {
    if (!deleting.value) {
        return;
    }

    router.delete(`/universes/${deleting.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = null;
        },
    });
}
</script>

<template>
    <Head :title="t('ui.universes_heading')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-5xl space-y-5">
            <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.28em] text-dorado">{{ t('ui.universes_kicker') }}</p>
                    <h1 class="mt-1 font-serif text-3xl text-heading sm:text-4xl">{{ t('ui.universes_heading') }}</h1>
                    <p class="mt-1 text-sm text-ink-muted">{{ t('ui.universes_subtitle') }}</p>
                </div>
                <Link v-if="canManage" href="/universes/create"
                    class="inline-flex items-center gap-2 self-start rounded-pill bg-accent px-4 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong motion-reduce:transition-none sm:self-auto">
                    <NavIcon name="plus" :size="16" />
                    {{ t('ui.universe_create') }}
                </Link>
            </header>

            <section v-if="universes.length" class="space-y-3 rounded-boutique border border-edge/60 bg-surface/60 p-3 shadow-boutique-soft sm:p-4">
                <div class="relative">
                    <NavIcon name="search" :size="17"
                        class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-soft" />
                    <input v-model="search" type="search" :placeholder="t('ui.universe_search_placeholder')"
                        class="w-full rounded-pill border border-edge bg-surface py-2.5 pl-11 pr-4 text-sm text-ink shadow-soft transition duration-200 placeholder:text-ink-soft focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25 motion-reduce:transition-none">
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="button" class="rounded-pill border px-3 py-1.5 text-xs font-medium transition duration-200 motion-reduce:transition-none"
                        :class="activeType === 'all' ? 'border-accent bg-accent text-on-accent' : 'border-edge bg-surface text-ink-muted hover:border-accent hover:text-accent'"
                        @click="activeType = 'all'">
                        {{ t('ui.universe_filter_all') }}
                    </button>
                    <button v-for="type in types" :key="type.key" type="button"
                        class="rounded-pill border px-3 py-1.5 text-xs font-medium transition duration-200 motion-reduce:transition-none"
                        :class="activeType === type.key ? 'border-accent bg-accent text-on-accent' : 'border-edge bg-surface text-ink-muted hover:border-accent hover:text-accent'"
                        @click="activeType = type.key">
                        {{ type.label }}
                    </button>
                </div>
            </section>

            <section v-if="universes.length === 0"
                class="rounded-boutique border border-dashed border-edge bg-surface/60 px-4 py-12 text-center">
                <div class="relative mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-accent-soft text-accent">
                    <NavIcon name="universes" :size="34" />
                    <span class="absolute -right-1 top-1 text-dorado"><NavIcon name="decorations" :size="16" /></span>
                </div>
                <h2 class="mt-4 font-serif text-2xl text-heading">{{ t('ui.universes_empty_title') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-sm text-ink-muted">{{ t('ui.universes_empty_help') }}</p>
            </section>

            <p v-else-if="filtered.length === 0"
                class="rounded-boutique border border-dashed border-edge bg-surface/60 p-8 text-center text-sm text-ink-muted">
                {{ t('ui.universe_filter_empty') }}
            </p>

            <div v-else class="space-y-4">
                <article v-for="universe in filtered" :key="universe.id"
                    class="overflow-hidden rounded-boutique border border-edge/60 bg-surface shadow-boutique-soft">
                    <button type="button" class="w-full text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent/40"
                        :aria-expanded="expandedId === universe.id" :aria-controls="`universe-panel-${universe.id}`"
                        @click="toggle(universe.id)">
                        <div class="relative overflow-hidden px-4 py-4 sm:px-5" :class="TYPE_TONES[universe.type] ?? TYPE_TONES.other">
                            <span class="pointer-events-none absolute right-20 top-3 text-dorado/40">
                                <NavIcon name="decorations" :size="16" />
                            </span>

                            <div class="relative z-10 flex items-start gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl"
                                    :class="TYPE_BADGES[universe.type] ?? TYPE_BADGES.other">
                                    <NavIcon :name="TYPE_ICONS[universe.type] ?? TYPE_ICONS.other" :size="21" />
                                </span>

                                <div class="min-w-0 flex-1">
                                    <span class="inline-flex rounded-pill px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.14em]"
                                        :class="TYPE_BADGES[universe.type] ?? TYPE_BADGES.other">
                                        {{ universe.type_label }}
                                    </span>
                                    <h2 class="mt-1 truncate font-serif text-xl leading-tight text-heading sm:text-2xl">
                                        {{ universe.name }}
                                    </h2>
                                    <p v-if="authorsFor(universe)" class="truncate text-xs text-ink-muted">
                                        {{ authorsFor(universe) }}
                                    </p>
                                    <p class="mt-0.5 inline-flex items-center gap-1.5 text-xs text-ink-muted">
                                        <NavIcon name="book" :size="13" />
                                        {{ t('ui.universe_books_count', { count: universe.total_books }) }}
                                    </p>
                                </div>

                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-dorado/40 bg-surface/70 text-ink-muted transition-transform duration-300"
                                    :class="{ 'rotate-180': expandedId === universe.id }">
                                    <NavIcon name="down" :size="16" />
                                </span>
                            </div>
                        </div>
                    </button>

                    <div :id="`universe-panel-${universe.id}`"
                        class="grid transition-[grid-template-rows] duration-300 ease-out motion-reduce:transition-none"
                        :class="expandedId === universe.id ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'"
                        :inert="expandedId !== universe.id">
                        <div class="overflow-hidden">
                            <div class="border-t border-edge/50 bg-surface p-4 sm:p-5">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <h3 class="font-serif text-lg text-heading">{{ t('ui.universe_order') }}</h3>
                                    <p class="text-xs text-ink-muted">{{ t('ui.universe_order_help') }}</p>
                                </div>

                                <div v-if="universe.books.length === 0"
                                    class="mt-3 rounded-boutique border border-dashed border-edge bg-surface-raised/40 px-4 py-8 text-center">
                                    <NavIcon name="book" :size="24" class="mx-auto text-dorado" />
                                    <p class="mt-2 text-sm text-ink-muted">{{ t('ui.universe_empty_help') }}</p>
                                </div>

                                <div v-else class="relative mt-4">
                                    <span class="pointer-events-none absolute inset-x-8 top-3 hidden h-px bg-gradient-to-r from-transparent via-dorado/40 to-transparent sm:block"
                                        aria-hidden="true"></span>

                                    <div class="grid grid-cols-2 gap-4 min-[420px]:grid-cols-3 sm:grid-cols-4 lg:grid-cols-5">
                                        <UniverseBookTile v-for="book in universe.books" :key="book.id" :book="book"
                                            :order="book.reading_order" can-add
                                            :adding="addingBookId === book.id"
                                            @add="addToLibrary(universe, book)" />
                                    </div>
                                </div>

                                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-edge/50 pt-4">
                                    <button v-if="canManage" type="button"
                                        class="inline-flex items-center gap-1.5 rounded-pill border border-danger/50 px-3.5 py-2 text-xs font-medium text-danger transition duration-200 hover:bg-danger/10 motion-reduce:transition-none"
                                        @click="confirmDelete(universe)">
                                        <NavIcon name="trash" :size="14" />
                                        {{ t('ui.delete') }}
                                    </button>

                                    <div class="flex flex-wrap gap-2 sm:ml-auto">
                                        <Link v-if="canManage" :href="`/universes/${universe.id}/edit`"
                                            class="inline-flex items-center gap-1.5 rounded-pill border border-dorado/40 bg-surface px-3.5 py-2 text-xs font-medium text-ink transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none">
                                            <NavIcon name="edit" :size="14" />
                                            {{ t('ui.edit_universe') }}
                                        </Link>
                                        <Link :href="`/universes/${universe.id}`"
                                            class="inline-flex items-center gap-1.5 rounded-pill bg-accent px-4 py-2 text-xs font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong motion-reduce:transition-none">
                                            {{ t('ui.universe_explore') }}
                                            <NavIcon name="arrow" :size="14" />
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <Modal v-if="deleting" :show="true" max-width="md" @close="deleting = null">
            <div class="p-6">
                <h2 class="font-serif text-lg text-heading">{{ t('ui.universe_delete_title') }}</h2>
                <p class="mt-2 text-sm text-ink-muted">{{ t('ui.universe_delete_confirm') }}</p>

                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" class="rounded-control border border-edge px-4 py-2 text-ink hover:bg-surface-raised"
                        @click="deleting = null">
                        {{ t('ui.cancel') }}
                    </button>
                    <button type="button" class="rounded-control bg-danger px-4 py-2 text-on-accent hover:bg-danger-strong"
                        @click="destroy">
                        {{ t('ui.delete') }}
                    </button>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
