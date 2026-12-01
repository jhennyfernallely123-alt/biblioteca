<script setup>
import { computed, ref, watch } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import NavIcon from '@/Components/NavIcon.vue';
import UniverseBookTile from '@/Components/UniverseBookTile.vue';
import UniverseDetailsFields from '@/Components/UniverseDetailsFields.vue';
import UniversePageHeader from '@/Components/UniversePageHeader.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AddBooksModal from '@/Pages/LiteraryUniverses/AddBooksModal.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    universe: { type: Object, required: true },
    books: { type: Array, required: true },
    types: { type: Array, required: true },
    openAdd: { type: Boolean, default: false },
});

const { t } = useI18n();

const form = useForm({
    name: props.universe.name,
    type: props.universe.type,
});

const addingBooks = ref(props.openAdd);
const removing = ref(null);

const orderedBooks = computed(
    () => [...props.books].sort((a, b) => a.reading_order - b.reading_order),
);

function handleAdded() {
    addingBooks.value = false;
    router.get(route('literary-universes.edit', props.universe.id), {}, {
        preserveScroll: true,
        preserveState: true,
    });
}

function move(book, direction) {
    const list = [...orderedBooks.value];
    const index = list.findIndex((item) => item.id === book.id);
    const target = index + direction;

    if (index < 0 || target < 0 || target >= list.length) {
        return;
    }

    [list[index], list[target]] = [list[target], list[index]];

    const orders = {};

    list.forEach((item, position) => {
        orders[item.id] = position + 1;
    });

    router.patch(route('literary-universes.reorder', props.universe.id), { orders }, {
        preserveScroll: true,
    });
}

function confirmRemove(book) {
    removing.value = book;
}

function removeBook() {
    if (!removing.value) {
        return;
    }

    const book = removing.value;
    removing.value = null;

    router.delete(route('literary-universes.books.destroy', [props.universe.id, book.id]), {
        preserveScroll: true,
    });
}

watch(() => form.type, () => {
    if (!props.types.some((type) => type.key === form.type)) {
        form.type = props.types[0]?.key ?? 'series';
    }
});
</script>

<template>
    <Head :title="t('ui.edit_universe')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-4xl space-y-5">
            <UniversePageHeader :title="t('ui.edit_universe')" :subtitle="t('ui.universe_edit_subtitle')"
                :back-href="`/universes/${universe.id}`" />

            <form class="space-y-6" @submit.prevent="form.patch(route('literary-universes.update', universe.id))">
                <section class="rounded-boutique border border-edge/60 bg-surface p-5 shadow-boutique-soft sm:p-6">
                    <UniverseDetailsFields v-model:name="form.name" v-model:type="form.type" :types="types"
                        :errors="form.errors" :heading="t('ui.universe_info_title')"
                        :subheading="t('ui.universe_info_subtitle')" />
                </section>

                <section class="rounded-boutique border border-edge/60 bg-surface p-5 shadow-boutique-soft sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent ring-1 ring-dorado/30">
                                <NavIcon name="reading" :size="21" />
                            </span>
                            <div>
                                <h2 class="font-serif text-xl text-heading">{{ t('ui.universe_order') }}</h2>
                                <p class="text-xs text-ink-muted">
                                    {{ t('ui.universe_books_count', { count: orderedBooks.length }) }}
                                </p>
                            </div>
                        </div>

                        <button type="button"
                            class="ml-auto inline-flex items-center gap-1.5 rounded-pill bg-accent px-4 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong hover:shadow-boutique disabled:cursor-not-allowed disabled:opacity-60 motion-reduce:transition-none"
                            :disabled="form.processing" @click="addingBooks = true">
                            <NavIcon name="plus" :size="15" />
                            {{ t('ui.universe_add_books') }}
                        </button>
                    </div>

                    <div v-if="!orderedBooks.length"
                        class="mt-4 rounded-boutique border border-dashed border-dorado/30 bg-surface-raised/40 px-4 py-10 text-center">
                        <span
                            class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-crema text-dorado ring-1 ring-dorado/30">
                            <NavIcon name="reading" :size="22" />
                        </span>
                        <p class="mt-3 text-sm font-medium text-ink">{{ t('ui.universe_empty_title') }}</p>
                        <p class="mx-auto mt-1 max-w-md text-xs text-ink-muted">{{ t('ui.universe_empty_help_edit') }}</p>
                    </div>

                    <div v-else class="relative mt-4">
                        <span
                            class="pointer-events-none absolute inset-x-8 top-3 hidden h-px bg-gradient-to-r from-transparent via-dorado/40 to-transparent sm:block"
                            aria-hidden="true"></span>

                        <div class="grid grid-cols-2 gap-4 min-[420px]:grid-cols-3 sm:grid-cols-4 lg:grid-cols-5">
                            <UniverseBookTile v-for="(book, index) in orderedBooks" :key="book.id" :book="book"
                                :order="index + 1" can-manage-order :first="index === 0"
                                :last="index === orderedBooks.length - 1" @move-up="move(book, -1)"
                                @move-down="move(book, 1)" @remove="confirmRemove(book)" />
                        </div>
                    </div>
                </section>

                <div
                    class="flex flex-col gap-3 border-t border-edge/60 pt-4 sm:flex-row sm:items-center sm:justify-between">
                    <Link :href="`/universes/${universe.id}`"
                        class="inline-flex items-center justify-center rounded-pill border border-edge bg-surface px-4 py-2.5 text-sm text-ink transition duration-200 hover:bg-surface-raised motion-reduce:transition-none">
                        {{ t('ui.cancel') }}
                    </Link>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-pill bg-accent px-4 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong hover:shadow-boutique disabled:cursor-not-allowed disabled:opacity-60 motion-reduce:transition-none"
                        :disabled="form.processing">
                        <NavIcon name="check" :size="16" />
                        {{ t('ui.save_changes') }}
                    </button>
                </div>
            </form>

            <AddBooksModal v-if="addingBooks" :show="true" :universe="{ ...universe, books: orderedBooks }"
                @close="addingBooks = false" @added="handleAdded" />

            <Modal v-if="removing" :show="true" max-width="md" @close="removing = null">
                <div class="p-6">
                    <h2 class="font-serif text-lg text-heading">{{ t('ui.universe_remove_book') }}</h2>
                    <p class="mt-2 text-sm text-ink-muted">{{ t('ui.universe_remove_book_confirm') }}</p>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button"
                            class="rounded-pill border border-edge px-4 py-2 text-sm text-ink hover:bg-surface-raised"
                            @click="removing = null">
                            {{ t('ui.cancel') }}
                        </button>
                        <button type="button"
                            class="rounded-pill bg-danger px-4 py-2 text-sm font-medium text-white hover:opacity-90"
                            @click="removeBook">
                            {{ t('ui.remove') }}
                        </button>
                    </div>
                </div>
            </Modal>
        </div>
    </AuthenticatedLayout>
</template>
