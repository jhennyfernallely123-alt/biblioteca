<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import BookcaseBand from '@/Components/BookcaseBand.vue';
import BookDragGhost from '@/Components/BookDragGhost.vue';
import DecorationDragGhost from '@/Components/DecorationDragGhost.vue';
import EmptyShelf from '@/Components/EmptyShelf.vue';
import NavIcon from '@/Components/NavIcon.vue';
import ShelfBoard from '@/Components/ShelfBoard.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { buildBands, insertBookInBand, packBands, visualDropTarget } from '@/bookcaseBands';
import { useLibraryDrag } from '@/useLibraryDrag';
import { currentSeason } from '@/seasons';

const props = defineProps({
    books: { type: Array, default: () => [] },
    decorations: { type: Array, default: () => [] },
    stats: {
        type: Object,
        default: () => ({ total: 0, pending: 0, reading: 0, finished: 0 }),
    },
});

const { t } = useI18n();
const season = currentSeason();

const statCards = computed(() => [
    { key: 'total', label: t('ui.library_stats_total'), icon: 'library', tone: 'bg-accent-soft text-accent' },
    { key: 'pending', label: t('ui.library_stats_pending'), icon: 'bookmark', tone: 'bg-dorado/15 text-dorado' },
    { key: 'reading', label: t('ui.library_stats_reading'), icon: 'reading', tone: 'bg-secondary/10 text-secondary' },
    { key: 'finished', label: t('ui.library_stats_finished'), icon: 'check', tone: 'bg-salvia/20 text-salvia' },
]);

const collectionLabel = computed(() => {
    const total = localBooks.value.length;

    return total === 1 ? t('ui.one_book') : t('ui.books_count', { count: total });
});

const bookcaseRef = ref(null);
const availableWidth = ref(0);
const isDesktop = ref(false);
let mediaQuery = null;
let resizeObserver = null;

const localBooks = ref(props.books.map((book) => ({ ...book })));
const localDecorations = ref(props.decorations.map((decoration) => ({ ...decoration })));
const notice = ref(null);
let noticeTimer = null;

watch(
    () => props.books,
    (books) => {
        localBooks.value = (books ?? []).map((book) => ({ ...book }));
    },
    { deep: true }
);

watch(
    () => props.decorations,
    (decorations) => {
        localDecorations.value = (decorations ?? []).map((decoration) => ({ ...decoration }));
    },
    { deep: true }
);

const availableRowWidth = computed(() => Math.max(0, availableWidth.value - 68));
const bands = computed(() =>
    isDesktop.value && availableRowWidth.value > 0
        ? packBands(localBooks.value, localDecorations.value, availableRowWidth.value)
        : buildBands(localBooks.value, localDecorations.value)
);
const visibleBands = computed(() =>
    bands.value.filter((band) => band.books.length > 0 || band.decorations.length > 0)
);

function showNotice(type, text) {
    window.clearTimeout(noticeTimer);
    notice.value = { type, text };
    noticeTimer = window.setTimeout(() => {
        notice.value = null;
    }, 4000);
}

function moveBook(book, insertion) {
    const band = visibleBands.value.find((item) => item.id === insertion?.shelfId);

    if (!band) {
        return;
    }

    const target = visualDropTarget(band, insertion, localBooks.value, book.id);

    const snapshot = localBooks.value;
    localBooks.value = insertBookInBand(localBooks.value, book, target.band, target.position);

    let settled = false;

    router.patch(
        '/bookcase/move',
        { book_id: book.id, band: target.band, position: target.position },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                settled = true;
            },
            onError: () => {
                settled = true;
                localBooks.value = snapshot;
                showNotice('error', t('ui.book_move_error'));
            },
            onFinish: () => {
                if (settled) {
                    return;
                }

                localBooks.value = snapshot;
                showNotice('error', t('ui.book_move_error'));
            },
        }
    );
}

function moveDecoration(decoration, bandId, anchor) {
    const band = visibleBands.value.find((item) => item.id === bandId);

    if (!band || !anchor) {
        return;
    }

    const anchorBook = band.books.find((book) => book.id === anchor.afterBookId);
    const shelfId = anchorBook?.shelf_id ?? band.books[0]?.shelf_id ?? decoration.shelf_id;

    if (shelfId == null) {
        return;
    }

    const next = localDecorations.value.map((item) => ({ ...item }));
    const moved = next.find((item) => item.id === decoration.id);

    if (!moved) {
        return;
    }

    moved.shelf_id = shelfId;
    moved.after_book_id = anchor.afterBookId;

    const group = next
        .filter(
            (item) =>
                item.id !== moved.id &&
                item.shelf_id === shelfId &&
                (item.after_book_id ?? null) === (anchor.afterBookId ?? null)
        )
        .sort((a, b) => a.sort - b.sort || a.id - b.id);

    const index = Math.max(0, Math.min(anchor.sort, group.length));

    group.splice(index, 0, moved);
    group.forEach((item, position) => {
        item.sort = position;
    });

    const snapshot = localDecorations.value;
    localDecorations.value = next;

    let settled = false;

    router.patch(
        `/decorations/${decoration.id}`,
        {
            shelf_id: shelfId,
            after_book_id: anchor.afterBookId,
            sort: anchor.sort,
        },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                settled = true;
            },
            onError: () => {
                settled = true;
                localDecorations.value = snapshot;
                showNotice('error', t('ui.decoration_move_error'));
            },
            onFinish: () => {
                if (settled) {
                    return;
                }

                localDecorations.value = snapshot;
                showNotice('error', t('ui.decoration_move_error'));
            },
        }
    );
}

function handleDrop(dragged, bandId, payload) {
    if (dragged.type === 'decoration') {
        moveDecoration(dragged.item, bandId, payload);

        return;
    }

    moveBook(dragged.item, payload);
}

const {
    draggedItem,
    dragMode,
    pointer,
    isDragging,
    dropTargetId,
    insertion,
    onPointerDown,
    onTouchStart,
    onContextMenu,
    onClickCapture,
} = useLibraryDrag(() => visibleBands.value, handleDrop, { virtual: true });

function measureBookcase() {
    if (bookcaseRef.value) {
        availableWidth.value = bookcaseRef.value.clientWidth;
    }
}

function syncViewport(event) {
    isDesktop.value = event.matches;
    measureBookcase();
}

onMounted(() => {
    if (typeof window.matchMedia === 'function') {
        mediaQuery = window.matchMedia('(min-width: 640px)');
        isDesktop.value = mediaQuery.matches;
        mediaQuery.addEventListener?.('change', syncViewport);
    }

    if (typeof ResizeObserver === 'function') {
        resizeObserver = new ResizeObserver(measureBookcase);
    }

    measureBookcase();

    if (resizeObserver && bookcaseRef.value) {
        resizeObserver.observe(bookcaseRef.value);
    }
});

watch(bookcaseRef, (element) => {
    if (!resizeObserver) {
        measureBookcase();

        return;
    }

    resizeObserver.disconnect();

    if (element) {
        resizeObserver.observe(element);
    }

    measureBookcase();
});

onBeforeUnmount(() => {
    window.clearTimeout(noticeTimer);
    mediaQuery?.removeEventListener?.('change', syncViewport);
    resizeObserver?.disconnect();
});
</script>

<template>
    <Head :title="t('ui.library_title')" />
    <AuthenticatedLayout>
        <p id="bookcase-drag-hint" class="sr-only">{{ t('ui.drag_hint') }}</p>

        <div class="space-y-5">
            <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.28em] text-dorado">{{ t('ui.library_kicker') }}</p>
                    <h1 class="mt-1 font-serif text-3xl text-heading sm:text-4xl">{{ t('ui.library_title') }}</h1>
                    <p class="mt-1 text-sm text-ink-muted">{{ t('ui.library_subtitle') }}</p>
                </div>
                <Link href="/books/create"
                    class="inline-flex items-center gap-2 self-start rounded-pill bg-accent px-4 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong motion-reduce:transition-none sm:self-auto">
                    <NavIcon name="plus" :size="16" />
                    {{ t('ui.add_book') }}
                </Link>
            </header>

            <section
                class="relative grid overflow-hidden rounded-boutique border border-dorado/25 bg-gradient-to-br from-accent-soft/60 via-surface to-surface-raised shadow-boutique-soft sm:grid-cols-[1.15fr_0.85fr]">
                <div class="relative z-10 space-y-2 p-5 sm:p-6">
                    <p class="text-[11px] uppercase tracking-[0.24em] text-dorado">{{ t('ui.library_banner_kicker') }}</p>
                    <h2 class="font-serif text-2xl leading-tight text-heading sm:text-3xl">{{ t('ui.library_banner_title') }}</h2>
                    <p class="max-w-md text-sm text-ink-muted">{{ t('ui.library_banner_description') }}</p>
                </div>
                <div class="relative h-36 bg-crema sm:h-auto sm:min-h-[178px]">
                    <img src="/biblioteca1.png" alt="" aria-hidden="true"
                        class="library-banner-image library-banner-image--light absolute inset-0 h-full w-full object-cover">
                    <img src="/bibllioteca2.png" alt="" aria-hidden="true"
                        class="library-banner-image library-banner-image--dark absolute inset-0 h-full w-full object-cover">
                </div>
            </section>

            <section class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                <article v-for="card in statCards" :key="card.key"
                    class="rounded-boutique border border-edge/60 bg-surface p-4 shadow-boutique-soft">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl" :class="card.tone">
                        <NavIcon :name="card.icon" :size="18" />
                    </span>
                    <p class="mt-2 font-serif text-3xl text-heading">{{ stats[card.key] }}</p>
                    <p class="text-xs text-ink-muted">{{ card.label }}</p>
                </article>
            </section>

            <section class="space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-serif text-xl text-heading sm:text-2xl">{{ t('ui.library_shelves_title') }}</h2>
                    <Link href="/shelves"
                        class="inline-flex items-center gap-1.5 text-xs font-medium text-accent underline-offset-4 hover:underline">
                        {{ t('ui.library_manage') }}
                        <NavIcon name="shelves" :size="14" />
                    </Link>
                </div>

                <div class="rounded-boutique border border-edge/50 bg-surface-raised/40 p-3 shadow-boutique-soft sm:p-4">
                    <div class="mb-3 flex items-center justify-between gap-2 px-1">
                        <p class="font-serif text-lg text-heading">{{ t('ui.library_collection') }}</p>
                        <span class="text-xs text-ink-muted">{{ collectionLabel }}</span>
                    </div>

                    <div v-if="localBooks.length === 0" class="shelf-case">
                        <div class="shelf-case__books">
                            <EmptyShelf :message="t('ui.empty_library')" />
                        </div>
                        <ShelfBoard />
                    </div>

                    <div
                        v-else
                        ref="bookcaseRef"
                        class="bookcase"
            aria-describedby="bookcase-drag-hint"
            @pointerdown="onPointerDown"
            @touchstart="onTouchStart"
            @contextmenu="onContextMenu"
            @click.capture="onClickCapture"
            @dragstart.prevent
        >
            <div class="bookcase__frame">
                <BookcaseBand
                    v-for="band in visibleBands"
                    :key="band.id"
                    :band="band"
                    :season="season"
                    :drag-active="isDragging"
                    :drop-target-id="dropTargetId"
                    :dragging-book-id="draggedItem?.type === 'book' ? draggedItem.item.id : null"
                    :dragging-decoration-id="draggedItem?.type === 'decoration' ? draggedItem.item.id : null"
                    :insertion="insertion"
                />
            </div>

            <div class="bookcase__plinth" aria-hidden="true">
                <span class="bookcase__door" />
                <span class="bookcase__door" />
            </div>
        </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <Link href="/shelves"
                        class="group flex items-start gap-3 rounded-boutique border border-edge/50 bg-accent-soft/60 p-4 transition duration-200 hover:-translate-y-0.5 hover:border-dorado/40 hover:shadow-boutique motion-reduce:transform-none motion-reduce:transition-none">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface/70 text-accent">
                            <NavIcon name="shelves" :size="20" />
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-ink">{{ t('ui.library_manage_shelves') }}</span>
                            <span class="mt-0.5 block text-xs text-ink-muted">{{ t('ui.library_manage_shelves_desc') }}</span>
                            <span class="mt-1 inline-flex items-center gap-1 text-xs font-medium text-accent">
                                {{ t('ui.library_personalize') }} <NavIcon name="arrow" :size="12" />
                            </span>
                        </span>
                    </Link>

                    <Link href="/decorations"
                        class="group flex items-start gap-3 rounded-boutique border border-edge/50 bg-tertiary/10 p-4 transition duration-200 hover:-translate-y-0.5 hover:border-dorado/40 hover:shadow-boutique motion-reduce:transform-none motion-reduce:transition-none">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface/70 text-tertiary">
                            <NavIcon name="decorations" :size="20" />
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-ink">{{ t('ui.library_decorations_title') }}</span>
                            <span class="mt-0.5 block text-xs text-ink-muted">{{ t('ui.library_decorations_desc') }}</span>
                            <span class="mt-1 inline-flex items-center gap-1 text-xs font-medium text-tertiary">
                                {{ t('ui.library_personalize') }} <NavIcon name="arrow" :size="12" />
                            </span>
                        </span>
                    </Link>
                </div>
            </section>
        </div>

        <BookDragGhost
            v-if="draggedItem?.type === 'book'"
            :book="draggedItem.item"
            :mode="dragMode"
            :x="pointer.x"
            :y="pointer.y"
        />

        <DecorationDragGhost
            v-else-if="draggedItem?.type === 'decoration'"
            :decoration="draggedItem.item"
            :x="pointer.x"
            :y="pointer.y"
        />

        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="translate-y-2 opacity-0"
            enter-to-class="translate-y-0 opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="notice"
                role="status"
                aria-live="polite"
                class="pointer-events-none fixed bottom-20 left-1/2 z-50 w-[calc(100%-2rem)] max-w-sm -translate-x-1/2 rounded-card border px-4 py-3 text-sm shadow-modal md:bottom-6"
                :class="
                    notice.type === 'error'
                        ? 'border-danger/40 bg-surface-raised text-danger'
                        : 'border-success/40 bg-surface-raised text-ink'
                "
            >
                {{ notice.text }}
            </div>
        </Transition>
    </AuthenticatedLayout>
</template>
