<script setup>
import { Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import Modal from './Modal.vue';
import NavIcon from './NavIcon.vue';
import BookCard from './BookCard.vue';
import BookSpine from './BookSpine.vue';
import EmptyShelf from './EmptyShelf.vue';
import ShelfBoard from './ShelfBoard.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    shelf: { type: Object, required: true },
    dragActive: { type: Boolean, default: false },
    dropTargetId: { type: Number, default: null },
    draggingBookId: { type: Number, default: null },
    insertion: { type: Object, default: null },
    reading: { type: Boolean, default: false },
    viewMode: { type: String, default: null },
});
const emit = defineEmits(['open-book', 'custom-view']);
const { t } = useI18n();

const isDropTarget = computed(() => props.dropTargetId === props.shelf.id);
const items = computed(() => props.shelf.books ?? []);
const collapsed = ref((props.shelf.books ?? []).length === 0);
const menuOpen = ref(false);
const renaming = ref(false);
const confirmingDelete = ref(false);
const draftName = ref(props.shelf.name ?? '');

watch(
    () => props.shelf.books?.length ?? 0,
    (count, previous) => {
        if (count > 0 && previous === 0) {
            collapsed.value = false;
        }
    }
);

const countLabel = computed(() =>
    items.value.length === 1
        ? t('ui.one_book')
        : t('ui.books_count', { count: items.value.length })
);

function effectiveMode(book) {
    return props.viewMode ?? book.view_mode;
}

function dropPositionFor(book) {
    if (props.insertion?.shelfId !== props.shelf.id || props.insertion?.bookId !== book.id) {
        return null;
    }

    return props.insertion.position;
}

function toggleBook(book) {
    router.patch(
        `/books/${book.id}/view-mode`,
        {
            view_mode: book.view_mode === 'spines' ? 'covers' : 'spines',
        },
        { preserveScroll: true, preserveState: true }
    );

    emit('custom-view');
}

function startRename() {
    draftName.value = props.shelf.name ?? '';
    renaming.value = true;
    menuOpen.value = false;
}

function saveRename() {
    const name = draftName.value.trim();

    if (!name) {
        return;
    }

    router.patch(`/shelves/${props.shelf.id}`, { name }, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            renaming.value = false;
        },
    });
}

function removeShelf() {
    router.delete(`/shelves/${props.shelf.id}`, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            confirmingDelete.value = false;
        },
    });
}
</script>

<template>
    <section
        :data-shelf-id="shelf.id"
        class="overflow-hidden rounded-boutique border border-edge/60 bg-surface shadow-boutique-soft transition duration-200"
        :class="{
            'shelf-drag-active': dragActive,
            'shelf-drop-target': isDropTarget,
        }"
    >
        <div class="flex flex-wrap items-center gap-3 px-3 py-3 sm:px-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent">
                <NavIcon name="shelves" :size="18" />
            </span>

            <div class="min-w-0 flex-1">
                <div v-if="renaming" class="flex flex-wrap items-center gap-2">
                    <input v-model="draftName" type="text" maxlength="120"
                        class="min-w-[10rem] flex-1 rounded-control border border-edge bg-surface px-2.5 py-1.5 text-sm text-ink focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25"
                        @keyup.enter="saveRename" @keyup.escape="renaming = false">
                    <button type="button" class="rounded-control bg-accent px-2.5 py-1.5 text-xs font-medium text-on-accent"
                        @click="saveRename">{{ t('ui.save') }}</button>
                    <button type="button" class="rounded-control border border-edge px-2.5 py-1.5 text-xs text-ink"
                        @click="renaming = false">{{ t('ui.cancel') }}</button>
                </div>
                <div v-else>
                    <h2 class="truncate font-serif text-lg leading-tight text-heading">{{ shelf.display_name ?? shelf.name }}</h2>
                    <span class="text-xs text-ink-muted">{{ countLabel }}</span>
                </div>
            </div>

            <span v-if="isDropTarget" class="rounded-pill bg-secondary px-2.5 py-1 text-xs font-semibold text-page">
                {{ t('ui.drop_here') }}
            </span>

            <div class="flex items-center gap-1.5">
                <Link v-if="!reading" :href="`/books/create?shelf_id=${shelf.id}`"
                    class="inline-flex items-center gap-1.5 rounded-pill border border-edge px-2.5 py-1.5 text-xs font-medium text-ink transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none">
                    <NavIcon name="plus" :size="14" />
                    <span class="hidden sm:inline">{{ t('ui.shelf_add') }}</span>
                </Link>

                <button type="button" class="flex h-8 w-8 items-center justify-center rounded-full border border-edge text-ink-muted transition duration-200 hover:border-accent hover:text-accent"
                    :aria-label="collapsed ? t('ui.shelf_expand') : t('ui.shelf_collapse')"
                    :title="collapsed ? t('ui.shelf_expand') : t('ui.shelf_collapse')"
                    @click="collapsed = !collapsed">
                    <NavIcon :name="collapsed ? 'down' : 'up'" :size="15" />
                </button>

                <div v-if="!reading" class="relative">
                    <button type="button" class="flex h-8 w-8 items-center justify-center rounded-full border border-edge text-ink-muted transition duration-200 hover:border-accent hover:text-accent"
                        :aria-label="t('ui.shelf_menu')" :title="t('ui.shelf_menu')" @click="menuOpen = !menuOpen">
                        <NavIcon name="dots" :size="16" />
                    </button>

                    <div v-if="menuOpen" class="fixed inset-0 z-20" @click="menuOpen = false"></div>
                    <div v-if="menuOpen"
                        class="absolute end-0 top-full z-30 mt-1 w-44 overflow-hidden rounded-card border border-edge bg-surface p-1 shadow-modal">
                        <button type="button" class="flex w-full items-center gap-2 rounded-control px-3 py-2 text-start text-sm text-ink hover:bg-surface-raised"
                            @click="startRename">
                            <NavIcon name="edit" :size="15" />
                            {{ t('ui.rename') }}
                        </button>
                        <button type="button" class="flex w-full items-center gap-2 rounded-control px-3 py-2 text-start text-sm text-danger hover:bg-danger/10"
                            @click="menuOpen = false; confirmingDelete = true">
                            <NavIcon name="close" :size="15" />
                            {{ t('ui.delete') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="collapsed" class="border-t border-edge/50 px-4 py-3">
            <p class="inline-flex items-center gap-2 text-sm text-ink-muted">
                <NavIcon name="book" :size="16" class="text-dorado" />
                {{ items.length === 0 ? t('ui.shelf_empty_message') : countLabel }}
            </p>
        </div>

        <div v-else class="px-3 pb-3 sm:px-4 sm:pb-4">
            <div class="shelf-case shelf-case--module">
                <div class="shelf-case__books">
                    <EmptyShelf v-if="items.length === 0" />

                    <div
                        v-else
                        class="scrollbar-hidden flex flex-row items-end gap-3 overflow-x-auto pb-1 sm:gap-4"
                    >
                        <template v-for="item in items" :key="item.id">
                            <div class="group relative shrink-0" :class="effectiveMode(item) === 'spines' ? '' : 'w-[100px] sm:w-[110px]'">
                                <BookSpine
                                    v-if="effectiveMode(item) === 'spines'"
                                    :book="item"
                                    :dragging="draggingBookId === item.id"
                                    :drop-position="dropPositionFor(item)"
                                    :reading="reading"
                                    @open="emit('open-book', $event)"
                                />
                                <BookCard
                                    v-else
                                    :book="item"
                                    :dragging="draggingBookId === item.id"
                                    :drop-position="dropPositionFor(item)"
                                    :reading="reading"
                                    @open="emit('open-book', $event)"
                                />

                                <button
                                    type="button"
                                    class="absolute -right-1 -top-1 z-10 flex h-7 w-7 items-center justify-center rounded-full border border-edge bg-surface-raised text-ink shadow-card transition-opacity focus-visible:opacity-100 sm:opacity-0 sm:group-hover:opacity-100 sm:focus-visible:opacity-100"
                                    :aria-label="t('ui.switch_view')"
                                    :title="t('ui.switch_view')"
                                    @pointerdown.stop
                                    @touchstart.stop
                                    @click.prevent.stop="toggleBook(item)"
                                >
                                    <svg v-if="effectiveMode(item) === 'spines'" class="h-4 w-4" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                                        <rect x="3.5" y="1.5" width="7" height="11" rx="1.4" stroke="currentColor" stroke-width="1.3" />
                                        <path d="M5.75 2v10" stroke="currentColor" stroke-width="1.3" />
                                    </svg>
                                    <svg v-else class="h-4 w-4" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                                        <path d="M4 2.5v9M7 2.5v9M10 2.5v9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <ShelfBoard />
            </div>
        </div>

        <Modal :show="confirmingDelete" max-width="sm" @close="confirmingDelete = false">
            <div class="space-y-4 p-5">
                <h3 class="font-serif text-xl text-heading">{{ t('ui.shelf_delete_confirm') }}</h3>
                <div class="flex justify-end gap-2">
                    <button type="button" class="rounded-control border border-edge px-3 py-2 text-sm text-ink"
                        @click="confirmingDelete = false">{{ t('ui.cancel') }}</button>
                    <button type="button" class="rounded-control bg-danger px-3 py-2 text-sm text-on-accent"
                        @click="removeShelf">{{ t('ui.delete') }}</button>
                </div>
            </div>
        </Modal>
    </section>
</template>
