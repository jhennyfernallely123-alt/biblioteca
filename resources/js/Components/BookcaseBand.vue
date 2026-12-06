<script setup>
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import BookCard from './BookCard.vue';
import BookSpine from './BookSpine.vue';
import EmptyShelf from './EmptyShelf.vue';
import LibraryDecoration from './LibraryDecoration.vue';
import ShelfBoard from './ShelfBoard.vue';
import { useI18n } from '@/i18n';
import { buildMixedItems } from '@/shelfSequence';

const props = defineProps({
    band: { type: Object, required: true },
    editMode: { type: Boolean, default: false },
    selectedDecorationId: { type: Number, default: null },
    draggingDecorationId: { type: Number, default: null },
    dragActive: { type: Boolean, default: false },
    dropTargetId: { type: Number, default: null },
    draggingBookId: { type: Number, default: null },
    draggedWidth: { type: Number, default: 0 },
    draggedHeight: { type: Number, default: 0 },
    insertion: { type: Object, default: null },
});

const emit = defineEmits(['decoration-pointerdown']);
const { t } = useI18n();

const isDropTarget = computed(() => props.dropTargetId === props.band.id);
const items = computed(() => props.band.items ?? buildMixedItems(props.band.books, props.band.decorations));
const displayItems = computed(() => {
    const movingKey = !props.dragActive
        ? null
        : props.draggingBookId !== null
        ? `b${props.draggingBookId}`
        : props.draggingDecorationId !== null
            ? `d${props.draggingDecorationId}`
            : null;
    const sequence = items.value.filter((item) => item.key !== movingKey);

    if (!props.dragActive || props.insertion?.shelfId !== props.band.id) {
        return sequence;
    }

    const targetIndex = props.insertion?.targetKey
        ? sequence.findIndex((item) => item.key === props.insertion.targetKey)
        : -1;
    const insertionIndex = targetIndex === -1
        ? sequence.length
        : targetIndex + (props.insertion.position === 'after' ? 1 : 0);

    sequence.splice(insertionIndex, 0, {
        key: `placeholder-${movingKey ?? 'item'}`,
        type: 'placeholder',
    });

    return sequence;
});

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

function dropPositionForDecoration(decoration) {
    if (props.insertion?.shelfId !== props.band.id || props.insertion?.decorationId !== decoration.id) {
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
        <div class="shelf-case__books library-shelf__interior" data-shelf-interior>
            <EmptyShelf v-if="displayItems.length === 0" />

            <TransitionGroup v-else name="library-sequence" tag="div" class="library-shelf__books scrollbar-hidden">
                <template v-for="item in displayItems" :key="item.key">
                    <div
                        v-if="item.type === 'placeholder'"
                        class="library-drop-placeholder"
                        data-drop-placeholder
                        :style="{ width: `${draggedWidth}px`, height: `${draggedHeight}px` }"
                        aria-hidden="true"
                    ></div>
                    <div
                        v-else-if="item.type === 'book'"
                        class="group relative shrink-0"
                        :class="item.book.view_mode === 'spines' ? '' : 'w-[100px] lg:w-[110px]'"
                        :data-item-key="item.key"
                    >
                        <BookSpine
                            v-if="item.book.view_mode === 'spines'"
                            :book="item.book"
                            :dragging="draggingBookId === item.book.id"
                            :drop-position="dropPositionForBook(item.book)"
                        />
                        <BookCard
                            v-else
                            :book="item.book"
                            :dragging="draggingBookId === item.book.id"
                            :drop-position="dropPositionForBook(item.book)"
                        />

                        <button
                            type="button"
                            class="absolute -right-1 -top-1 z-10 flex h-7 w-7 items-center justify-center rounded-full border border-edge bg-surface-raised text-ink shadow-card transition-opacity focus-visible:opacity-100 sm:opacity-0 sm:group-hover:opacity-100 sm:focus-visible:opacity-100"
                            :aria-label="t('ui.switch_view')"
                            :title="t('ui.switch_view')"
                            @pointerdown.stop
                            @touchstart.stop
                            @click.prevent.stop="toggleView(item.book)"
                        >
                            <svg
                                v-if="item.book.view_mode === 'spines'"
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

                    <LibraryDecoration
                        v-else-if="item.type === 'decoration'"
                        :decoration="item.decoration"
                        :item-key="item.key"
                        :editable="editMode"
                        :selected="selectedDecorationId === item.decoration.id"
                        :dragging="draggingDecorationId === item.decoration.id"
                        :drop-position="dropPositionForDecoration(item.decoration)"
                        @pointerdown="emit('decoration-pointerdown', item.decoration, $event)"
                    />
                </template>
            </TransitionGroup>
        </div>

        <ShelfBoard />
    </section>
</template>
