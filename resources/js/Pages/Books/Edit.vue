<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import RatingField from '@/Components/RatingField.vue';
import FloatingInput from '@/Components/FloatingInput.vue';
import ReadingLightbox from '@/Components/ReadingLightbox.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    book: { type: Object, required: true },
});

const { t } = useI18n();
const genres = ['fantasia', 'romance', 'misterio', 'ciencia_ficcion', 'aventura', 'historica', 'terror', 'poesia', 'ensayo', 'autoayuda', 'infantil', 'juvenil', 'clasico', 'otros'];
const ratingFields = [
    { key: 'rating', kind: 'star', label: 'ui.rating_stars' },
    { key: 'spice_rating', kind: 'chili', label: 'ui.rating_spice' },
    { key: 'heart_rating', kind: 'heart', label: 'ui.rating_hearts' },
    { key: 'drop_rating', kind: 'drop', label: 'ui.rating_drops' },
    { key: 'crystal_rating', kind: 'crystal', label: 'ui.rating_crystals' },
];

const coverUrl = computed(() => (props.book.cover_path ? `/covers/${props.book.id}` : null));
const coverInput = ref(null);
const readingOpen = ref(false);

function onCoverChange(event) {
    form.cover = event.target.files[0] ?? null;
}

function openCoverPicker() {
    coverInput.value?.click();
}

const form = useForm({
    title: props.book.title ?? '',
    author: props.book.author ?? '',
    genre: props.book.genre ?? null,
    isbn: props.book.isbn ?? '',
    publisher: props.book.publisher ?? '',
    published_year: props.book.published_year ?? null,
    total_pages: props.book.total_pages ?? null,
    shelf_id: props.book.shelf_id,
    rating: props.book.rating ?? 0,
    spice_rating: props.book.spice_rating ?? 0,
    heart_rating: props.book.heart_rating ?? 0,
    drop_rating: props.book.drop_rating ?? 0,
    crystal_rating: props.book.crystal_rating ?? 0,
    notes: props.book.notes ?? '',
    cover: null,
    cover_url: null,
});

function submit() {
    form.patch(`/books/${props.book.id}`, { forceFormData: true, preserveScroll: true });
}

function destroy() {
    if (window.confirm(t('ui.delete_book_confirm'))) {
        router.delete(`/books/${props.book.id}`);
    }
}
</script>

<template>
    <Head :title="t('ui.edit_page_title', { title: book.title })" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-3xl">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <h1 class="text-2xl sm:text-3xl">{{ t('ui.edit_book_title') }}</h1>
                <Link href="/" class="rounded-control bg-accent px-3 py-2 text-sm sm:px-4 sm:py-2 text-on-accent sm:text-base hover:bg-accent-strong">
                    {{ t('ui.back') }}
                </Link>
            </div>

            <form class="w-full" @submit.prevent="submit">
            <div class="flex flex-row items-stretch gap-3 sm:gap-6">
                <div class="flex w-24 shrink-0 flex-col items-center gap-4 sm:w-[180px]">
                    <div class="relative aspect-[2/3] w-full shrink-0 overflow-hidden rounded-card bg-surface shadow-card ring-1 ring-edge">
                        <img
                            v-if="coverUrl"
                            :src="coverUrl"
                            :alt="t('ui.cover_alt', { title: book.title })"
                            class="h-full w-full object-cover"
                        >
                        <div v-else class="flex h-full items-center justify-center p-2 text-center font-serif text-sm text-ink sm:p-4">
                            {{ book.title }}
                        </div>

                        <button
                            type="button"
                            class="absolute right-1 top-1 flex h-7 w-7 items-center justify-center rounded-full border border-edge bg-surface-raised/90 text-ink shadow-card transition-colors hover:bg-surface hover:text-accent"
                            :aria-label="t('ui.change_cover')"
                            :title="t('ui.change_cover')"
                            @click="openCoverPicker"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M2.5 5.5h2l1-1.5h5l1 1.5h2a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-11a1 1 0 0 1-1-1v-6a1 1 0 0 1 1-1z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round" />
                                <circle cx="8" cy="9" r="2.2" stroke="currentColor" stroke-width="1.3" />
                            </svg>
                        </button>
                    </div>

                    <div
                        class="flex w-full flex-1 flex-col justify-between gap-2 py-2 max-sm:[&_[data-rating-field]]:flex-col max-sm:[&_[data-rating-field]]:items-start max-sm:[&_[data-rating-field]]:gap-0.5"
                        role="group"
                        :aria-label="t('ui.rating_heading')"
                    >
                        <RatingField
                            v-for="field in ratingFields"
                            :key="field.key"
                            v-model="form[field.key]"
                            :kind="field.kind"
                            :label="t(field.label)"
                        />
                    </div>
                </div>

                <div class="min-w-0 flex-1 space-y-3">
                    <FloatingInput v-model="form.title" :label="t('ui.title_placeholder')" :placeholder="t('ui.title_placeholder')" :error="form.errors.title" />

                    <FloatingInput v-model="form.author" :label="t('ui.author_placeholder')" :placeholder="t('ui.author_placeholder')" :error="form.errors.author" />
                    <FloatingInput v-model="form.isbn" :label="t('ui.isbn')" :placeholder="t('ui.isbn')" :error="form.errors.isbn" />
                    <FloatingInput v-model="form.publisher" :label="t('ui.publisher_placeholder')" :placeholder="t('ui.publisher_placeholder')" :error="form.errors.publisher" />
                    <FloatingInput v-model="form.published_year" type="number" number :label="t('ui.year_placeholder')" :placeholder="t('ui.year_placeholder')" :error="form.errors.published_year" />
                    <FloatingInput v-model="form.total_pages" type="number" number min="1" inputmode="numeric" :label="t('ui.reading_total_pages')" :placeholder="t('ui.reading_total_pages')" :error="form.errors.total_pages" />
                    <FloatingInput v-model="form.genre" as="select" :label="t('ui.reviews_genre')" :error="form.errors.genre">
                        <option value="">—</option>
                        <option v-for="g in genres" :key="g" :value="g">{{ t(`ui.genre_${g}`) }}</option>
                    </FloatingInput>
                </div>
            </div>

            <div class="mt-4 space-y-3">
                <FloatingInput v-model="form.notes" as="textarea" :label="t('ui.notes_placeholder')" :placeholder="t('ui.notes_placeholder')" :error="form.errors.notes" />

                <input
                    ref="coverInput"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="hidden"
                    @change="onCoverChange"
                />

                <div class="flex flex-wrap gap-2">
                    <button
                        type="button"
                        class="flex items-center gap-2 rounded-control border border-accent/40 px-4 py-2 text-accent hover:bg-accent/10"
                        @click="readingOpen = true"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                            <path d="M5 3.2v9.6L13 8z" />
                        </svg>
                        {{ t('ui.reading_open') }}
                    </button>
                    <button type="submit" class="rounded-control bg-accent px-4 py-2 text-on-accent hover:bg-accent-strong" :disabled="form.processing">
                        {{ t('ui.save') }}
                    </button>
                    <button type="button" class="rounded-control border border-danger px-4 py-2 text-danger hover:bg-danger/10" @click="destroy">
                        {{ t('ui.delete') }}
                    </button>
                </div>
            </div>
        </form>
        </div>

        <ReadingLightbox
            v-if="readingOpen"
            :book="book"
            @close="readingOpen = false"
        />
    </AuthenticatedLayout>
</template>
