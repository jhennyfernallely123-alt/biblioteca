<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import BookCard from './BookCard.vue';
import BookSpine from './BookSpine.vue';
import EmptyShelf from './EmptyShelf.vue';
import LibraryDecoration from './LibraryDecoration.vue';
import ShelfBoard from './ShelfBoard.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    band: { type: Object, required: true },
    editMode: { type: Boolean, default: false },
    selectedDecorationId: { type: Number, default: null },
    draggingDecorationId: { type: Number, default: null },
    dragActive: { type: Boolean, default: false },
    dropTargetId: { type: Number, default: null },
    draggingBookId: { type: Number, default: null },
    insertion: { type: Object, default: null },
});

const emit = defineEmits(['decoration-pointerdown']);
const { t } = useI18n();
const interior = ref(null);
const interiorWidth = ref(0);
const interiorHeight = ref(0);
let observer = null;

function measureInterior() {
    if (!interior.value) {
        return;
    }

    interiorWidth.value = Math.max(0, interior.value.clientWidth - 24);
    interiorHeight.value = interior.value.clientHeight;
}

onMounted(() => {
    if (typeof ResizeObserver === 'function') {
        observer = new ResizeObserver(measureInterior);
        observer.observe(interior.value);
    }

    measureInterior();
});

onBeforeUnmount(() => {
    observer?.disconnect();
});

const isDropTarget = computed(() => props.dropTargetId === props.band.id);

function toggleView(book) {
    router.patch(
        `/books/${book.id}/view-mode`,
        { view_mode: book.view_mode === 'spines' ? 'covers' : 'spines' },
        { preserveScroll: true, preserveState: true }
    );
}

function dropPositionForBook(book) {
    if (props.insertion?.shelfId !== props.band.id || props.insertion?.bookId !== book.id) {
        return null;
    }

    return props.insertion.position;
}
</script>

<template>
    <section
        class="library-shelf"
        :class="{
            'library-shelf--editing': editMode,
            'shelf-drag-active': dragActive,
            'shelf-drop-target': isDropTarget,
        }"
        :data-shelf-id="band.id"
    >
        <div ref="interior" class="shelf-case__books library-shelf__interior" data-shelf-interior>
            <EmptyShelf v-if="band.books.length === 0 && band.decorations.length === 0" />

            <div v-else class="library-shelf__books scrollbar-hidden">
                <div
                    v-for="book in band.books"
                    :key="book.id"
                    class="group relative shrink-0"
                    :class="book.view_mode === 'spines' ? '' : 'w-[100px] lg:w-[110px]'"
                >
                    <BookSpine
                        v-if="book.view_mode === 'spines'"
                        :book="book"
                        :dragging="draggingBookId === book.id"
                        :drop-position="dropPositionForBook(book)"
                    />
                    <BookCard
                        v-else
                        :book="book"
                        :dragging="draggingBookId === book.id"
                        :drop-position="dropPositionForBook(book)"
                    />

                    <button
                        type="button"
                        class="absolute -right-1 -top-1 z-10 flex h-7 w-7 items-center justify-center rounded-full border border-edge bg-surface-raised text-ink shadow-card transition-opacity focus-visible:opacity-100 sm:opacity-0 sm:group-hover:opacity-100 sm:focus-visible:opacity-100"
                        :aria-label="t('ui.switch_view')"
                        :title="t('ui.switch_view')"
                        @pointerdown.stop
                        @touchstart.stop
                        @click.prevent.stop="toggleView(book)"
                    >
                        <svg
                            v-if="book.view_mode === 'spines'"
                            class="h-4 w-4"
                            viewBox="0 0 14 14"
                            fill="none"
                            aria-hidden="true"
                        >
                            <rect x="3.5" y="1.5" width="7" height="11" rx="1.4" stroke="currentColor" stroke-width="1.3" />
                            <path d="M5.75 2v10" stroke="currentColor" stroke-width="1.3" />
                        </svg>
                        <svg
                            v-else
                            class="h-4 w-4"
                            viewBox="0 0 14 14"
                            fill="none"
                            aria-hidden="true"
                        >
                            <path d="M4 2.5v9M7 2.5v9M10 2.5v9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="library-shelf__decorations">
                <LibraryDecoration
                    v-for="decoration in band.decorations"
                    :key="decoration.id"
                    :decoration="decoration"
                    :shelf-width="interiorWidth"
                    :shelf-height="interiorHeight"
                    :editable="editMode"
                    :selected="selectedDecorationId === decoration.id"
                    :dragging="draggingDecorationId === decoration.id"
                    @pointerdown="emit('decoration-pointerdown', decoration, $event)"
                />
            </div>
        </div>

        <ShelfBoard />
    </section>
</template>
