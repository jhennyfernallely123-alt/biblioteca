<script setup>
import { Head, router } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import BookcaseBand from '@/Components/BookcaseBand.vue';
import BookDragGhost from '@/Components/BookDragGhost.vue';
import DecorationDragGhost from '@/Components/DecorationDragGhost.vue';
import DecorationToolbar from '@/Components/DecorationToolbar.vue';
import NavIcon from '@/Components/NavIcon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { buildBands } from '@/bookcaseBands';
import { ITEM_GAP, bookWidth } from '@/bookDimensions';
import { decorationAsset } from '@/decorations';
import { decorationBaseSize } from '@/decorationSizes';
import { fitBandsToWidth, normalizeMixedBands, reorderMixedItems } from '@/shelfSequence';
import { useLibraryDrag } from '@/useLibraryDrag';

const props = defineProps({
    books: { type: Array, default: () => [] },
    decorations: { type: Array, default: () => [] },
});

const { t } = useI18n();

const localBooks = ref(props.books.map((book) => ({ ...book })));
const localDecorations = ref(props.decorations.map((decoration) => ({ ...decoration })));
const bookcaseElement = ref(null);
const availableWidth = ref(0);
const shelfHeight = ref(260);
const aspectByAsset = ref({});
const editMode = ref(false);
const selectedId = ref(null);
const scaleSnapshot = ref(null);
const notice = ref(null);
let noticeTimer = null;
let toolbarTimer = null;
let resizeObserver = null;

const desktopViewport = () => typeof window !== 'undefined' && window.innerWidth >= 1024;

function widthForBook(book) {
    return bookWidth(book, { desktop: desktopViewport() });
}

function widthForDecoration(decoration) {
    const asset = decorationAsset(decoration.kind);
    const aspect = aspectByAsset.value[asset] ?? (asset.endsWith('.svg') ? 1 : 0.8);

    return decorationBaseSize(decoration.kind) * (decoration.scale ?? 1) * shelfHeight.value * aspect;
}

const storedBands = computed(() => buildBands(localBooks.value, localDecorations.value));
const bands = computed(() =>
    fitBandsToWidth(
        storedBands.value,
        availableWidth.value,
        widthForBook,
        widthForDecoration,
        ITEM_GAP
    )
);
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
const selectedScale = computed(() => Math.round((selectedDecoration.value?.scale ?? 1) * 100));
const toolbarStyle = ref({});
const toolbarArrowStyle = ref({});
const toolbarPlacement = ref('above');

watch(
    () => props.books,
    (books) => {
        localBooks.value = (books ?? []).map((book) => ({ ...book }));
    },
    { deep: true }
);

watch(
    visibleBands,
    async () => {
        await nextTick();
        measureBookcase();
    },
    { flush: 'post' }
);

watch(
    () => props.decorations,
    (decorations) => {
        localDecorations.value = (decorations ?? []).map((decoration) => ({ ...decoration }));

        if (selectedId.value && !selectedDecoration.value) {
            selectedId.value = null;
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

function measureBookcase() {
    if (!bookcaseElement.value) {
        return;
    }

    const row = bookcaseElement.value.querySelector('.library-shelf__books');
    const interior = bookcaseElement.value.querySelector('[data-shelf-interior]');
    const width = row?.clientWidth ?? Math.max(0, (interior?.clientWidth ?? 0) - 24);
    const height = row?.clientHeight ?? interior?.clientHeight ?? 260;

    if (availableWidth.value !== width) {
        availableWidth.value = width;
    }

    if (shelfHeight.value !== height) {
        shelfHeight.value = height;
    }
}

async function loadDecorationAspectMap() {
    try {
        const response = await fetch('/assets/decorations/illustrated/manifest.json');

        if (!response.ok) {
            return;
        }

        const manifest = await response.json();
        aspectByAsset.value = Object.fromEntries(
            manifest
                .filter((item) => item.width > 0 && item.height > 0)
                .map((item) => [item.file, item.width / item.height])
        );
    } catch {
        aspectByAsset.value = {};
    }
}

onMounted(() => {
    measureBookcase();
    loadDecorationAspectMap();

    if (typeof ResizeObserver === 'function' && bookcaseElement.value) {
        resizeObserver = new ResizeObserver(measureBookcase);
        resizeObserver.observe(bookcaseElement.value);
    }

    window.addEventListener('resize', onViewportChange);
    window.addEventListener('scroll', updateToolbarPosition, true);
    document.addEventListener('click', onDocumentClick);
    refreshToolbar();
});

function persistMixedSequence(dragged, bandId, insertion) {
    if (!insertion) {
        return;
    }

    const snapshotBooks = localBooks.value;
    const snapshotDecorations = localDecorations.value;
    const movingKey = `${dragged.type === 'book' ? 'b' : 'd'}${dragged.item.id}`;
    const reordered = reorderMixedItems(
        visibleBands.value,
        movingKey,
        bandId,
        insertion.targetKey,
        insertion.position
    );
    const normalized = normalizeMixedBands(
        fitBandsToWidth(reordered, availableWidth.value, widthForBook, widthForDecoration, ITEM_GAP)
    );

    if (normalized.payload.length === 0) {
        return;
    }

    localBooks.value = normalized.books;
    localDecorations.value = normalized.decorations;

    let settled = false;

    router.patch(
        '/bookcase/sequence',
        { items: normalized.payload },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                settled = true;
            },
            onError: () => {
                settled = true;
                localBooks.value = snapshotBooks;
                localDecorations.value = snapshotDecorations;
                showNotice('error', dragged.type === 'book' ? t('ui.book_move_error') : t('ui.decoration_move_error'));
            },
            onFinish: () => {
                if (settled) {
                    return;
                }

                localBooks.value = snapshotBooks;
                localDecorations.value = snapshotDecorations;
                showNotice('error', dragged.type === 'book' ? t('ui.book_move_error') : t('ui.decoration_move_error'));
            },
        }
    );
}

function handleDrop(dragged, bandId, insertion) {
    persistMixedSequence(dragged, bandId, insertion);
}

const {
    draggedItem,
    dragSize,
    dragMode,
    pointer,
    isDragging,
    dropTargetId,
    insertion,
    onPointerDown,
    onTouchStart,
    onContextMenu,
    onClickCapture,
} = useLibraryDrag(() => visibleBands.value, handleDrop, {
    virtual: true,
    enabled: () => editMode.value,
});

const toolbarVisible = computed(() => editMode.value && selectedDecoration.value !== null && !isDragging.value);

function updateToolbarPosition() {
    if (!toolbarVisible.value || typeof window === 'undefined') {
        return;
    }

    const element = bookcaseElement.value?.querySelector(`[data-decoration-id="${selectedId.value}"]`);
    const toolbar = document.querySelector('[data-decoration-toolbar]');

    if (!element || !toolbar) {
        return;
    }

    const rect = element.getBoundingClientRect();

    if (window.innerWidth < 640) {
        toolbarPlacement.value = 'bottom';
        toolbarStyle.value = { left: '12px', right: '12px', top: 'auto', bottom: '12px' };
        toolbarArrowStyle.value = {};

        return;
    }

    const toolbarRect = toolbar.getBoundingClientRect();
    const gap = 14;
    const margin = 12;
    const above = rect.top - toolbarRect.height - gap >= margin;

    toolbarPlacement.value = above ? 'above' : 'below';

    const mainRect = document.querySelector('main')?.getBoundingClientRect();
    const leftBoundary = Math.max(margin, mainRect?.left ?? margin);
    const rightBoundary = Math.min(window.innerWidth - margin, mainRect?.right ?? window.innerWidth - margin);
    const centered = rect.left + rect.width / 2 - toolbarRect.width / 2;
    const left = Math.max(leftBoundary, Math.min(centered, rightBoundary - toolbarRect.width));
    const wantedTop = above ? rect.top - toolbarRect.height - gap : rect.bottom + gap;
    const top = Math.max(margin, Math.min(wantedTop, window.innerHeight - toolbarRect.height - margin));

    toolbarStyle.value = { left: `${left}px`, top: `${top}px` };
    toolbarArrowStyle.value = {
        left: `${Math.max(16, Math.min(rect.left + rect.width / 2 - left, toolbarRect.width - 16))}px`,
    };
}

async function refreshToolbar() {
    await nextTick();
    updateToolbarPosition();
    window.clearTimeout(toolbarTimer);
    toolbarTimer = window.setTimeout(updateToolbarPosition, 220);
}

function onViewportChange() {
    measureBookcase();
    updateToolbarPosition();
}

function onDocumentClick(event) {
    if (!toolbarVisible.value || isDragging.value) {
        return;
    }

    if (event.target.closest?.('[data-decoration-toolbar], [data-decoration-id]')) {
        return;
    }

    selectedId.value = null;
}

watch(
    [selectedId, editMode, isDragging, selectedScale, visibleBands],
    refreshToolbar,
    { flush: 'post' }
);

function toggleEditMode() {
    editMode.value = !editMode.value;
    selectedId.value = null;
}

function selectDecoration(decoration) {
    selectedId.value = decoration.id;
}

function persistDecoration(decoration, scale, previous = decoration.scale ?? 1) {
    router.patch(
        `/decorations/${decoration.id}`,
        { scale },
        {
            preserveScroll: true,
            preserveState: true,
            onError: () => {
                decoration.scale = previous;
                showNotice('error', t('ui.decoration_move_error'));
            },
        }
    );
}

function changeScale(delta) {
    if (!selectedDecoration.value) {
        return;
    }

    const decoration = selectedDecoration.value;
    const previous = decoration.scale ?? 1;
    const scale = Math.min(1.6, Math.max(0.6, previous + delta));
    decoration.scale = Number(scale.toFixed(2));
    persistDecoration(decoration, decoration.scale, previous);
}

function captureScaleSnapshot() {
    scaleSnapshot.value = selectedDecoration.value?.scale ?? 1;
}

function previewScale(value) {
    if (selectedDecoration.value) {
        selectedDecoration.value.scale = value;
    }
}

function savePreviewedScale() {
    if (!selectedDecoration.value) {
        return;
    }

    const decoration = selectedDecoration.value;
    const previous = scaleSnapshot.value ?? decoration.scale ?? 1;
    persistDecoration(decoration, decoration.scale ?? 1, previous);
    scaleSnapshot.value = decoration.scale ?? 1;
}

function moveSelectedToBand(bandId) {
    if (!selectedDecoration.value) {
        return;
    }

    const band = visibleBands.value.find((item) => item.id === bandId);

    if (!band) {
        return;
    }

    const key = `d${selectedDecoration.value.id}`;
    const items = (band.items ?? []).filter((item) => item.key !== key);
    const lastItem = items.at(-1) ?? null;

    persistMixedSequence(
        { type: 'decoration', item: selectedDecoration.value },
        bandId,
        { shelfId: bandId, targetKey: lastItem?.key ?? null, position: 'after' }
    );

    refreshToolbar().then(() => {
        bookcaseElement.value
            ?.querySelector(`[data-decoration-id="${selectedId.value}"]`)
            ?.scrollIntoView({ block: 'nearest', inline: 'nearest' });
    });
}

function resetSelected() {
    if (!selectedDecoration.value) {
        return;
    }

    const decoration = selectedDecoration.value;
    const previous = decoration.scale ?? 1;
    decoration.scale = 1;
    persistDecoration(decoration, 1, previous);
}

function removeSelected() {
    if (!selectedDecoration.value) {
        return;
    }

    const id = selectedDecoration.value.id;

    router.patch(`/decorations/${id}/unplace`, {}, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            localDecorations.value = localDecorations.value.filter((decoration) => decoration.id !== id);
            selectedId.value = null;
        },
    });
}

onBeforeUnmount(() => {
    window.clearTimeout(noticeTimer);
    window.clearTimeout(toolbarTimer);
    window.removeEventListener('resize', onViewportChange);
    window.removeEventListener('scroll', updateToolbarPosition, true);
    document.removeEventListener('click', onDocumentClick);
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

                <button
                    type="button"
                    data-library-edit-toggle
                    class="inline-flex items-center gap-2 self-start rounded-pill border px-4 py-2.5 text-sm font-medium transition duration-200 motion-reduce:transition-none sm:self-auto"
                    :class="
                        editMode
                            ? 'fixed bottom-[190px] right-3 z-[60] border-accent bg-accent text-on-accent shadow-glow-accent sm:bottom-auto sm:right-5 sm:top-5'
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
                    ref="bookcaseElement"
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
                        :dragging-decoration-id="draggedItem?.type === 'decoration' ? draggedItem.item.id : null"
                        :drag-active="isDragging"
                        :drop-target-id="dropTargetId"
                        :dragging-book-id="draggedItem?.type === 'book' ? draggedItem.item.id : null"
                        :dragged-width="dragSize.width"
                        :dragged-height="dragSize.height"
                        :insertion="insertion"
                        @decoration-pointerdown="selectDecoration"
                    />
                </div>

            </section>
        </div>

        <DecorationToolbar
            v-if="toolbarVisible"
            :decoration="selectedDecoration"
            :scale="selectedScale"
            :shelf-options="shelfOptions"
            :current-band="selectedDecoration?.band"
            :placement="toolbarPlacement"
            :position-style="toolbarStyle"
            :arrow-style="toolbarArrowStyle"
            @close="selectedId = null"
            @decrease="changeScale(-0.05)"
            @increase="changeScale(0.05)"
            @capture-scale="captureScaleSnapshot"
            @preview-scale="previewScale"
            @save-scale="savePreviewedScale"
            @reset="resetSelected"
            @remove="removeSelected"
            @move="moveSelectedToBand"
            @location-toggle="refreshToolbar"
        />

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
