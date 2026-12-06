<script setup>
import { Head, router } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import BookcaseBand from '@/Components/BookcaseBand.vue';
import BookDragGhost from '@/Components/BookDragGhost.vue';
import NavIcon from '@/Components/NavIcon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { buildBands, insertBookInBand, visualDropTarget } from '@/bookcaseBands';
import { decorationBaseSize } from '@/decorationSizes';
import { useLibraryDrag } from '@/useLibraryDrag';

const props = defineProps({
    books: { type: Array, default: () => [] },
    decorations: { type: Array, default: () => [] },
});

const { t } = useI18n();

const localBooks = ref(props.books.map((book) => ({ ...book })));
const localDecorations = ref(props.decorations.map((decoration) => ({ ...decoration })));
const editMode = ref(false);
const selectedId = ref(null);
const selectedSnapshot = ref(null);
const draggingDecorationId = ref(null);
const notice = ref(null);
let noticeTimer = null;
let decorationDrag = null;

const bands = computed(() => buildBands(localBooks.value, localDecorations.value));
const visibleBands = computed(() => bands.value);
const selectedDecoration = computed(
    () => localDecorations.value.find((decoration) => decoration.id === selectedId.value) ?? null
);
const shelfOptions = computed(() =>
    visibleBands.value.map((band, index) => ({
        id: band.id,
        label: t('ui.library_shelf_number', { number: index + 1 }),
    }))
);
const selectedPosition = computed(() => Math.round(selectedDecoration.value?.x ?? 50));
const selectedScale = computed(() => Math.round((selectedDecoration.value?.scale ?? 1) * 100));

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

        if (selectedId.value && !selectedDecoration.value) {
            selectedId.value = null;
            selectedSnapshot.value = null;
        }
    },
    { deep: true }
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
} = useLibraryDrag(() => visibleBands.value, (dragged, bandId, payload) => {
    if (dragged.type === 'book') {
        moveBook(dragged.item, payload);
    }
}, { virtual: true, decorations: false });

function toggleEditMode() {
    editMode.value = !editMode.value;

    if (!editMode.value) {
        selectedId.value = null;
        selectedSnapshot.value = null;
        cleanupDecorationDrag();
    }
}

function selectDecoration(decoration) {
    selectedId.value = decoration.id;
    selectedSnapshot.value = {
        band: decoration.band ?? 0,
        x: decoration.x ?? 50,
        scale: decoration.scale ?? 1,
    };
}

function updateDecoration(decoration, patch) {
    Object.assign(decoration, patch);
}

function persistDecoration(decoration, snapshot) {
    const previous = snapshot ?? {
        band: decoration.band ?? 0,
        x: decoration.x ?? 50,
        scale: decoration.scale ?? 1,
    };

    router.patch(
        `/decorations/${decoration.id}`,
        {
            band: decoration.band ?? 0,
            x: decoration.x ?? 50,
            scale: decoration.scale ?? 1,
        },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                if (selectedId.value === decoration.id) {
                    selectedSnapshot.value = {
                        band: decoration.band ?? 0,
                        x: decoration.x ?? 50,
                        scale: decoration.scale ?? 1,
                    };
                }
            },
            onError: () => {
                Object.assign(decoration, previous);
                showNotice('error', t('ui.decoration_move_error'));
            },
        }
    );
}

function updateSelected(patch) {
    if (selectedDecoration.value) {
        updateDecoration(selectedDecoration.value, patch);
    }
}

function saveSelected() {
    if (selectedDecoration.value) {
        persistDecoration(selectedDecoration.value, selectedSnapshot.value);
    }
}

function commitSelected(patch) {
    if (!selectedDecoration.value) {
        return;
    }

    const decoration = selectedDecoration.value;
    const snapshot = {
        band: decoration.band ?? 0,
        x: decoration.x ?? 50,
        scale: decoration.scale ?? 1,
    };

    updateDecoration(decoration, patch);
    persistDecoration(decoration, snapshot);
}

function changeScale(delta) {
    if (!selectedDecoration.value) {
        return;
    }

    const scale = Math.min(1.6, Math.max(0.6, (selectedDecoration.value.scale ?? 1) + delta));
    commitSelected({ scale: Number(scale.toFixed(2)) });
}

function moveSelectedToBand(bandId) {
    if (!selectedDecoration.value) {
        return;
    }

    commitSelected({ band: bandId });
}

function resetSelected() {
    commitSelected({ x: 50, scale: 1 });
}

function removeSelected() {
    if (!selectedDecoration.value) {
        return;
    }

    const id = selectedDecoration.value.id;

    router.delete(`/decorations/${id}`, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            localDecorations.value = localDecorations.value.filter((decoration) => decoration.id !== id);
            selectedId.value = null;
            selectedSnapshot.value = null;
        },
    });
}

function onDecorationPointerDown(decoration, event) {
    if (!editMode.value) {
        return;
    }

    event.preventDefault();
    event.stopPropagation();
    selectDecoration(decoration);
    cleanupDecorationDrag();

    decorationDrag = {
        id: decoration.id,
        pointerId: event.pointerId,
        startX: event.clientX,
        startY: event.clientY,
        moved: false,
        origin: {
            band: decoration.band ?? 0,
            x: decoration.x ?? 50,
            scale: decoration.scale ?? 1,
        },
    };

    window.addEventListener('pointermove', onDecorationPointerMove, { passive: false });
    window.addEventListener('pointerup', onDecorationPointerUp);
    window.addEventListener('pointercancel', onDecorationPointerCancel);
}

function onDecorationPointerMove(event) {
    if (!decorationDrag || event.pointerId !== decorationDrag.pointerId) {
        return;
    }

    const distance = Math.hypot(
        event.clientX - decorationDrag.startX,
        event.clientY - decorationDrag.startY
    );

    if (!decorationDrag.moved && distance < 4) {
        return;
    }

    if (!decorationDrag.moved) {
        decorationDrag.moved = true;
        draggingDecorationId.value = decorationDrag.id;
        document.body.classList.add('decoration-dragging');
    }

    event.preventDefault();

    const shelf = document.elementFromPoint(event.clientX, event.clientY)?.closest('[data-shelf-id]');
    const interior = shelf?.querySelector('[data-shelf-interior]');

    if (!shelf || !interior) {
        return;
    }

    const rect = interior.getBoundingClientRect();
    const decoration = localDecorations.value.find((item) => item.id === decorationDrag.id);

    if (!decoration) {
        return;
    }

    const objectSize = decorationBaseSize(decoration.kind)
        * (decoration.scale ?? 1)
        * rect.height;
    const usableWidth = Math.max(1, rect.width - 24);
    const halfPercent = (objectSize / 2 / usableWidth) * 100;
    const x = halfPercent >= 50
        ? 50
        : Math.min(100 - halfPercent, Math.max(halfPercent, ((event.clientX - rect.left - 12) / usableWidth) * 100));

    updateDecoration(decoration, {
        band: Number(shelf.dataset.shelfId),
        x: Number(x.toFixed(2)),
    });
}

function onDecorationPointerUp(event) {
    if (!decorationDrag || event.pointerId !== decorationDrag.pointerId) {
        return;
    }

    const { id, moved, origin } = decorationDrag;
    cleanupDecorationDrag();

    if (!moved) {
        return;
    }

    const decoration = localDecorations.value.find((item) => item.id === id);

    if (decoration) {
        persistDecoration(decoration, origin);
    }
}

function onDecorationPointerCancel(event) {
    if (!decorationDrag || event.pointerId !== decorationDrag.pointerId) {
        return;
    }

    const decoration = localDecorations.value.find((item) => item.id === decorationDrag.id);

    if (decoration) {
        Object.assign(decoration, decorationDrag.origin);
    }

    cleanupDecorationDrag();
}

function cleanupDecorationDrag() {
    if (decorationDrag) {
        window.removeEventListener('pointermove', onDecorationPointerMove);
        window.removeEventListener('pointerup', onDecorationPointerUp);
        window.removeEventListener('pointercancel', onDecorationPointerCancel);
    }

    decorationDrag = null;
    draggingDecorationId.value = null;
    document.body.classList.remove('decoration-dragging');
}

onBeforeUnmount(() => {
    window.clearTimeout(noticeTimer);
    cleanupDecorationDrag();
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

                <button
                    type="button"
                    data-library-edit-toggle
                    class="inline-flex items-center gap-2 self-start rounded-pill border px-4 py-2.5 text-sm font-medium transition duration-200 motion-reduce:transition-none sm:self-auto"
                    :class="
                        editMode
                            ? 'border-accent bg-accent text-on-accent shadow-glow-accent'
                            : 'border-edge bg-surface text-ink hover:border-accent hover:text-accent'
                    "
                    :aria-pressed="editMode"
                    @click="toggleEditMode"
                >
                    <NavIcon name="decorations" :size="16" />
                    {{ editMode ? t('ui.library_personalize_done') : t('ui.library_personalize') }}
                </button>
            </header>

            <section class="space-y-3">
                <div
                    class="shelf-case shelf-case--module library-case"
                    aria-describedby="bookcase-drag-hint"
                    @pointerdown="onPointerDown"
                    @touchstart="onTouchStart"
                    @contextmenu="onContextMenu"
                    @click.capture="onClickCapture"
                    @dragstart.prevent
                >
                    <BookcaseBand
                        v-for="band in visibleBands"
                        :key="band.id"
                        :band="band"
                        :edit-mode="editMode"
                        :selected-decoration-id="selectedId"
                        :dragging-decoration-id="draggingDecorationId"
                        :drag-active="isDragging"
                        :drop-target-id="dropTargetId"
                        :dragging-book-id="draggedItem?.type === 'book' ? draggedItem.item.id : null"
                        :insertion="insertion"
                        @decoration-pointerdown="onDecorationPointerDown"
                    />
                </div>

                <div
                    v-if="editMode"
                    class="rounded-boutique border border-edge/60 bg-surface p-4 shadow-boutique-soft sm:p-5"
                    data-library-edit-panel
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-dorado">
                                {{ t('ui.library_personalize_label') }}
                            </p>
                            <h2 class="mt-1 font-serif text-xl text-heading">
                                {{ selectedDecoration ? t(`ui.decoration_${selectedDecoration.kind}`) : t('ui.library_select_decoration') }}
                            </h2>
                        </div>
                        <p v-if="selectedDecoration" class="text-xs text-ink-muted">
                            {{ t('ui.library_selected_decoration') }}
                        </p>
                    </div>

                    <template v-if="selectedDecoration">
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <label class="block">
                                <span class="flex items-center justify-between text-xs font-medium text-ink-muted">
                                    {{ t('ui.library_horizontal_position') }}
                                    <span>{{ selectedPosition }}%</span>
                                </span>
                                <input
                                    :value="selectedPosition"
                                    type="range"
                                    min="2"
                                    max="98"
                                    step="1"
                                    class="mt-2 w-full accent-accent"
                                    @input="updateSelected({ x: Number($event.target.value) })"
                                    @change="saveSelected"
                                >
                            </label>

                            <label class="block">
                                <span class="flex items-center justify-between text-xs font-medium text-ink-muted">
                                    {{ t('ui.library_decoration_size') }}
                                    <span>{{ selectedScale }}%</span>
                                </span>
                                <input
                                    :value="selectedScale"
                                    type="range"
                                    min="60"
                                    max="160"
                                    step="5"
                                    class="mt-2 w-full accent-accent"
                                    @input="updateSelected({ scale: Number($event.target.value) / 100 })"
                                    @change="saveSelected"
                                >
                            </label>
                        </div>

                        <div class="mt-4 flex flex-wrap items-end gap-3">
                            <div>
                                <p class="mb-2 text-xs font-medium text-ink-muted">{{ t('ui.library_location') }}</p>
                                <div class="flex flex-wrap gap-2">
                                    <button
                                        v-for="shelf in shelfOptions"
                                        :key="shelf.id"
                                        type="button"
                                        class="rounded-pill border px-3 py-1.5 text-xs font-medium transition duration-200 motion-reduce:transition-none"
                                        :class="
                                            selectedDecoration.band === shelf.id
                                                ? 'border-accent bg-accent text-on-accent'
                                                : 'border-edge bg-surface text-ink-muted hover:border-accent hover:text-accent'
                                        "
                                        @click="moveSelectedToBand(shelf.id)"
                                    >
                                        {{ shelf.label }}
                                    </button>
                                </div>
                            </div>

                            <div class="ml-auto flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    class="flex h-9 w-9 items-center justify-center rounded-full border border-edge text-lg text-ink-muted transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none"
                                    :aria-label="t('ui.library_decrease_size')"
                                    :title="t('ui.library_decrease_size')"
                                    @click="changeScale(-0.05)"
                                >
                                    −
                                </button>
                                <button
                                    type="button"
                                    class="flex h-9 w-9 items-center justify-center rounded-full border border-edge text-lg text-ink-muted transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none"
                                    :aria-label="t('ui.library_increase_size')"
                                    :title="t('ui.library_increase_size')"
                                    @click="changeScale(0.05)"
                                >
                                    +
                                </button>
                                <button
                                    type="button"
                                    class="rounded-pill border border-edge px-3.5 py-2 text-xs font-medium text-ink-muted transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none"
                                    @click="resetSelected"
                                >
                                    {{ t('ui.library_reset_position') }}
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-pill border border-danger/50 px-3.5 py-2 text-xs font-semibold text-danger transition duration-200 hover:bg-danger/10 motion-reduce:transition-none"
                                    @click="removeSelected"
                                >
                                    <NavIcon name="trash" :size="14" />
                                    {{ t('ui.decoration_remove_button') }}
                                </button>
                            </div>
                        </div>
                    </template>

                    <p v-else class="mt-2 text-sm text-ink-muted">
                        {{ t('ui.library_select_decoration_help') }}
                    </p>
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
