<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';
import BookDragGhost from '@/Components/BookDragGhost.vue';
import NavIcon from '@/Components/NavIcon.vue';
import ReadingLightbox from '@/Components/ReadingLightbox.vue';
import Shelf from '@/Components/Shelf.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { moveBookWithin, sameBookOrder } from '@/libraryOrder';
import { useLibraryDrag } from '@/useLibraryDrag';

const props = defineProps({
    shelves: { type: Array, required: true },
    readingBooks: { type: Array, default: () => [] },
});

const { t } = useI18n();
const page = usePage();

const query = ref('');
const viewOverride = ref(null);
const creatingShelf = ref(false);
const newShelfName = ref('');
const createForm = ref(null);
const errors = computed(() => page.props.errors ?? {});

function cloneShelves(shelves) {
    return shelves.map((shelf) => ({
        ...shelf,
        books: (shelf.books ?? []).map((book) => ({ ...book })),
    }));
}

const localShelves = ref(cloneShelves(props.shelves));
const localReading = ref(props.readingBooks.map((book) => ({ ...book })));
const selectedBook = ref(null);
const notice = ref(null);
let noticeTimer = null;

watch(
    () => props.shelves,
    (shelves) => {
        localShelves.value = cloneShelves(shelves);
    },
    { deep: true }
);

watch(
    () => props.readingBooks,
    (books) => {
        localReading.value = (books ?? []).map((book) => ({ ...book }));
    },
    { deep: true }
);

const searchActive = computed(() => query.value.trim().length > 0);

function matchesQuery(book, term) {
    return [book.title, book.author, book.isbn]
        .filter(Boolean)
        .some((value) => String(value).toLowerCase().includes(term));
}

const visibleShelves = computed(() => {
    const term = query.value.trim().toLowerCase();

    return localShelves.value
        .map((shelf) => ({
            ...shelf,
            books: term ? shelf.books.filter((book) => matchesQuery(book, term)) : shelf.books,
        }))
        .filter((shelf) => !term || shelf.books.length > 0);
});

const visibleReading = computed(() => {
    const term = query.value.trim().toLowerCase();

    return term
        ? localReading.value.filter((book) => matchesQuery(book, term))
        : localReading.value;
});

const stats = computed(() => {
    const books = localShelves.value.flatMap((shelf) => shelf.books);

    return {
        library: books.length,
        pending: books.filter((book) => book.reading_status === 'none').length,
        reading: books.filter((book) => book.reading_status === 'reading').length,
        read: books.filter((book) => book.reading_status === 'finished').length,
    };
});

const statCards = computed(() => [
    { key: 'library', label: t('ui.shelves_in_library'), icon: 'library', tone: 'bg-accent-soft text-accent' },
    { key: 'pending', label: t('ui.shelves_pending'), icon: 'bookmark', tone: 'bg-dorado/15 text-dorado' },
    { key: 'reading', label: t('ui.shelves_reading'), icon: 'reading', tone: 'bg-secondary/10 text-secondary' },
    { key: 'read', label: t('ui.shelves_read'), icon: 'check', tone: 'bg-salvia/20 text-salvia' },
]);

const commonView = computed(() => {
    const modes = new Set(localShelves.value.flatMap((shelf) => shelf.books.map((book) => book.view_mode)));

    if (modes.size === 0) {
        return 'covers';
    }

    return modes.size === 1 ? [...modes][0] : null;
});

const activeView = computed(() => viewOverride.value ?? commonView.value);

const readingShelf = computed(() => ({
    id: 'reading',
    name: t('ui.reading_shelf'),
    display_name: t('ui.reading_shelf'),
    books: visibleReading.value,
}));

function createShelf() {
    const name = newShelfName.value.trim();

    if (!name) {
        return;
    }

    router.post('/shelves', { name }, {
        preserveScroll: true,
        onSuccess: () => {
            newShelfName.value = '';
            creatingShelf.value = false;
        },
    });
}

function openCreateForm() {
    creatingShelf.value = true;

    nextTick(() => {
        createForm.value?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
}

function openReading(book) {
    selectedBook.value = book;
}

function applyReadingUpdate(book) {
    localReading.value =
        book.status === 'reading'
            ? localReading.value.map((item) => (item.id === book.id ? { ...item, ...book } : item))
            : localReading.value.filter((item) => item.id !== book.id);

    localShelves.value.forEach((shelf) => {
        const target = shelf.books.find((item) => item.id === book.id);

        if (target) {
            Object.assign(target, book);
        }
    });

    if (selectedBook.value?.id === book.id) {
        selectedBook.value = { ...selectedBook.value, ...book };
    }
}

function showNotice(type, text) {
    window.clearTimeout(noticeTimer);
    notice.value = { type, text };
    noticeTimer = window.setTimeout(() => {
        notice.value = null;
    }, 4000);
}

function moveBook(book, targetShelfId) {
    const sourceShelf = localShelves.value.find((shelf) =>
        shelf.books.some((item) => item.id === book.id)
    );
    const targetShelf = localShelves.value.find((shelf) => shelf.id === targetShelfId);

    if (!sourceShelf || !targetShelf || sourceShelf.id === targetShelf.id) {
        return;
    }

    const snapshot = cloneShelves(localShelves.value);
    const index = sourceShelf.books.findIndex((item) => item.id === book.id);
    const [moved] = sourceShelf.books.splice(index, 1);

    moved.shelf_id = targetShelf.id;
    targetShelf.books.push(moved);

    let settled = false;

    router.patch(
        `/books/${book.id}/move`,
        { shelf_id: targetShelf.id },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                settled = true;
                showNotice(
                    'success',
                    t('ui.book_moved', {
                        title: book.title,
                        shelf: targetShelf.display_name ?? targetShelf.name,
                    })
                );
            },
            onError: () => {
                settled = true;
                localShelves.value = snapshot;
                showNotice('error', t('ui.book_move_error'));
            },
            onFinish: () => {
                if (settled) {
                    return;
                }

                localShelves.value = snapshot;
                showNotice('error', t('ui.book_move_error'));
            },
        }
    );
}

function reorderBook(book, shelfId, target) {
    const shelf = localShelves.value.find((item) => item.id === shelfId);

    if (!shelf) {
        return;
    }

    const nextBooks = moveBookWithin(
        shelf.books,
        book.id,
        target.bookId,
        target.position
    );

    if (sameBookOrder(shelf.books, nextBooks)) {
        return;
    }

    const snapshot = cloneShelves(localShelves.value);
    shelf.books = nextBooks;

    let settled = false;

    router.patch(
        '/books/reorder',
        {
            shelf_id: shelf.id,
            ids: nextBooks.map((item) => item.id),
        },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                settled = true;
                showNotice('success', t('ui.book_reordered'));
            },
            onError: () => {
                settled = true;
                localShelves.value = snapshot;
                showNotice('error', t('ui.book_reorder_error'));
            },
            onFinish: () => {
                if (settled) {
                    return;
                }

                localShelves.value = snapshot;
                showNotice('error', t('ui.book_reorder_error'));
            },
        }
    );
}

function handleDrop(dragged, targetShelfId, target = null) {
    if (target) {
        reorderBook(dragged.item, targetShelfId, target);

        return;
    }

    moveBook(dragged.item, targetShelfId);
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
} = useLibraryDrag(() => localShelves.value, handleDrop);

function guardPointer(event) {
    if (!searchActive.value) {
        onPointerDown(event);
    }
}

function guardTouch(event) {
    if (!searchActive.value) {
        onTouchStart(event);
    }
}

function guardContext(event) {
    if (!searchActive.value) {
        onContextMenu(event);
    }
}

function guardClick(event) {
    if (!searchActive.value) {
        onClickCapture(event);
    }
}

onBeforeUnmount(() => {
    window.clearTimeout(noticeTimer);
});
</script>

<template>
    <Head :title="t('ui.shelves_heading')" />
    <AuthenticatedLayout>
        <div class="space-y-5">
            <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.28em] text-dorado">{{ t('ui.shelves_kicker') }}</p>
                    <h1 class="mt-1 font-serif text-3xl text-heading sm:text-4xl">{{ t('ui.shelves_heading') }}</h1>
                    <p class="mt-1 text-sm text-ink-muted">{{ t('ui.shelves_subtitle') }}</p>
                </div>
                <Link href="/books/create"
                    class="inline-flex items-center gap-2 self-start rounded-pill bg-accent px-4 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong motion-reduce:transition-none sm:self-auto">
                    <NavIcon name="plus" :size="16" />
                    {{ t('ui.add_book') }}
                </Link>
            </header>

            <section class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                <article v-for="card in statCards" :key="card.key"
                    class="rounded-boutique border border-edge/60 bg-surface p-3 shadow-boutique-soft sm:p-4">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl" :class="card.tone">
                        <NavIcon :name="card.icon" :size="17" />
                    </span>
                    <p class="mt-2 font-serif text-2xl text-heading">{{ stats[card.key] }}</p>
                    <p class="text-[11px] text-ink-muted">{{ card.label }}</p>
                </article>
            </section>

            <section class="space-y-3 rounded-boutique border border-edge/60 bg-surface/60 p-3 shadow-boutique-soft sm:p-4">
                <div class="flex flex-col gap-2 lg:flex-row lg:items-center">
                    <div class="relative flex-1">
                        <NavIcon name="search" :size="17"
                            class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-soft" />
                        <input v-model="query" type="search" :placeholder="t('ui.shelves_search')"
                            class="w-full rounded-pill border border-edge bg-surface py-2.5 pl-11 pr-4 text-sm text-ink shadow-soft transition duration-200 placeholder:text-ink-soft focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25 motion-reduce:transition-none">
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <div class="inline-flex items-center rounded-pill border border-edge bg-surface p-0.5">
                            <button type="button" class="rounded-pill px-3 py-1.5 text-xs font-medium transition duration-200 motion-reduce:transition-none"
                                :class="activeView === 'covers' ? 'bg-accent text-on-accent' : 'text-ink-muted hover:text-ink'"
                                @click="viewOverride = 'covers'">
                                {{ t('ui.covers') }}
                            </button>
                            <button type="button" class="rounded-pill px-3 py-1.5 text-xs font-medium transition duration-200 motion-reduce:transition-none"
                                :class="activeView === 'spines' ? 'bg-accent text-on-accent' : 'text-ink-muted hover:text-ink'"
                                @click="viewOverride = 'spines'">
                                {{ t('ui.spines') }}
                            </button>
                        </div>

                        <button type="button" @click="openCreateForm"
                            class="inline-flex items-center gap-2 rounded-pill bg-accent px-3.5 py-2 text-xs font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong motion-reduce:transition-none">
                            <NavIcon name="plus" :size="14" />
                            {{ t('ui.shelves_new') }}
                        </button>
                    </div>
                </div>

                <div v-if="creatingShelf" id="shelf-create-form" ref="createForm"
                    class="flex flex-col gap-2 rounded-card border border-edge bg-surface p-3 sm:flex-row sm:items-center">
                    <input v-model="newShelfName" type="text" :placeholder="t('ui.new_shelf_placeholder')"
                        class="flex-1 rounded-control border border-edge bg-surface px-3 py-2 text-sm text-ink focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25"
                        @keyup.enter="createShelf">
                    <div class="flex gap-2">
                        <button type="button" class="rounded-control bg-accent px-3 py-2 text-sm text-on-accent"
                            @click="createShelf">{{ t('ui.save') }}</button>
                        <button type="button" class="rounded-control border border-edge px-3 py-2 text-sm text-ink"
                            @click="creatingShelf = false">{{ t('ui.cancel') }}</button>
                    </div>
                </div>
                <p v-if="errors.name" class="text-xs text-danger">{{ errors.name }}</p>
            </section>

            <p id="book-drag-hint" class="sr-only">{{ t('ui.drag_hint') }}</p>

            <Shelf
                v-if="readingShelf.books.length"
                :shelf="readingShelf"
                reading
                :view-mode="viewOverride"
                @open-book="openReading"
                @custom-view="viewOverride = null"
            />

            <div
                class="space-y-4 sm:space-y-5"
                aria-describedby="book-drag-hint"
                @pointerdown="guardPointer"
                @touchstart="guardTouch"
                @contextmenu="guardContext"
                @click.capture="guardClick"
                @dragstart.prevent
            >
                <Shelf
                    v-for="shelf in visibleShelves"
                    :key="shelf.id"
                    :shelf="shelf"
                    :drag-active="!searchActive && isDragging"
                    :drop-target-id="dropTargetId"
                    :dragging-book-id="draggedItem?.type === 'book' ? draggedItem.item.id : null"
                    :insertion="insertion"
                    :view-mode="viewOverride"
                    @custom-view="viewOverride = null"
                />

                <div v-if="searchActive && visibleShelves.length === 0"
                    class="rounded-boutique border border-dashed border-edge bg-surface/60 px-4 py-10 text-center">
                    <NavIcon name="search" :size="26" class="mx-auto text-dorado" />
                    <p class="mt-2 text-sm text-ink-muted">{{ t('ui.no_results') }}</p>
                </div>
            </div>

            <button type="button" @click="openCreateForm"
                class="flex w-full flex-col items-center justify-center gap-1 rounded-boutique border border-dashed border-edge bg-surface/50 px-4 py-6 text-center transition duration-200 hover:border-accent hover:bg-surface motion-reduce:transition-none">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-accent-soft text-accent">
                    <NavIcon name="plus" :size="20" />
                </span>
                <span class="text-sm font-medium text-ink">{{ t('ui.shelves_create_cta') }}</span>
                <span class="text-xs text-ink-muted">{{ t('ui.shelves_create_hint') }}</span>
            </button>
        </div>

        <BookDragGhost
            v-if="draggedItem?.type === 'book'"
            :book="draggedItem.item"
            :mode="dragMode"
            :x="pointer.x"
            :y="pointer.y"
        />

        <ReadingLightbox
            v-if="selectedBook"
            :book="selectedBook"
            @close="selectedBook = null"
            @updated="applyReadingUpdate"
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
