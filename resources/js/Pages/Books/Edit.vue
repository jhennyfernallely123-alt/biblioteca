<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import BookField from '@/Components/BookField.vue';
import NavIcon from '@/Components/NavIcon.vue';
import RatingField from '@/Components/RatingField.vue';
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
    genre: props.book.genre ?? '',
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
        <div class="mx-auto w-full max-w-5xl space-y-5">
            <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.28em] text-dorado">{{ t('ui.edit_book_kicker') }}</p>
                    <h1 class="mt-1 font-serif text-3xl text-heading sm:text-4xl">{{ t('ui.edit_book_title') }}</h1>
                    <p class="mt-1 text-sm text-ink-muted">{{ t('ui.edit_book_subtitle') }}</p>
                </div>
                <Link href="/"
                    class="inline-flex items-center gap-2 self-end rounded-pill border border-edge bg-surface px-4 py-2.5 text-sm font-medium text-ink transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none">
                    <NavIcon name="back" :size="16" />
                    {{ t('ui.back') }}
                </Link>
            </header>

            <form class="space-y-5" @submit.prevent="submit">
                <div class="grid gap-5 lg:grid-cols-[280px_minmax(0,1fr)]">
                    <div class="space-y-5">
                        <section class="rounded-boutique border border-edge/60 bg-surface p-4 shadow-boutique-soft">
                            <div class="relative aspect-[2/3] overflow-hidden rounded-xl bg-surface-sunken shadow-card">
                                <img v-if="coverUrl" :src="coverUrl"
                                    :alt="t('ui.cover_alt', { title: book.title })"
                                    class="h-full w-full object-contain">

                                <div v-else class="flex h-full items-center justify-center p-4 text-center font-serif text-lg text-ink">
                                    {{ book.title }}
                                </div>
                            </div>

                            <input ref="coverInput" type="file" accept="image/jpeg,image/png,image/webp" class="hidden"
                                @change="onCoverChange">

                            <button type="button" @click="openCoverPicker"
                                class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-pill border border-accent/40 bg-accent-soft/50 px-3 py-2 text-xs font-medium text-accent transition duration-200 hover:bg-accent-soft motion-reduce:transition-none">
                                <NavIcon name="camera" :size="15" />
                                {{ t('ui.change_cover') }}
                            </button>

                            <div class="mt-3 text-center">
                                <p class="font-serif text-lg leading-tight text-heading">{{ form.title || book.title }}</p>
                                <p class="text-xs text-ink-muted">{{ form.author || book.author }}</p>
                            </div>
                        </section>

                        <section class="rounded-boutique border border-edge/60 bg-surface p-4 shadow-boutique-soft">
                            <h2 class="inline-flex items-center gap-2 font-serif text-lg text-heading">
                                <NavIcon name="reviews" :size="17" class="text-dorado" />
                                {{ t('ui.book_ratings_title') }}
                            </h2>

                            <div class="mt-2 divide-y divide-edge/50">
                                <div v-for="field in ratingFields" :key="field.key" class="py-2.5">
                                    <RatingField v-model="form[field.key]" :kind="field.kind" :label="t(field.label)" row />
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="space-y-5">
                        <section class="rounded-boutique border border-edge/60 bg-surface p-4 shadow-boutique-soft sm:p-5">
                            <div class="mb-4 flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent">
                                    <NavIcon name="book" :size="20" />
                                </span>
                                <div>
                                    <h2 class="font-serif text-lg text-heading">{{ t('ui.book_info_title') }}</h2>
                                    <p class="text-xs text-ink-muted">{{ t('ui.book_info_subtitle') }}</p>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <BookField v-model="form.title" :label="t('ui.title_placeholder')"
                                    :placeholder="t('ui.title_placeholder')" :error="form.errors.title" />
                                <BookField v-model="form.author" :label="t('ui.author_placeholder')"
                                    :placeholder="t('ui.author_placeholder')" :error="form.errors.author" />
                                <BookField v-model="form.isbn" :label="t('ui.isbn')" :placeholder="t('ui.isbn')"
                                    :error="form.errors.isbn" />
                                <BookField v-model="form.publisher" :label="t('ui.publisher_placeholder')"
                                    :placeholder="t('ui.publisher_placeholder')" :error="form.errors.publisher" />

                                <div class="grid gap-3 sm:grid-cols-2">
                                    <BookField v-model="form.published_year" type="number" number
                                        :label="t('ui.year_placeholder')" :placeholder="t('ui.year_placeholder')"
                                        :error="form.errors.published_year" />
                                    <BookField v-model="form.total_pages" type="number" number min="1"
                                        inputmode="numeric" :label="t('ui.reading_total_pages')"
                                        :placeholder="t('ui.reading_total_pages')" :error="form.errors.total_pages" />
                                </div>

                                <BookField v-model="form.genre" as="select" :label="t('ui.reviews_genre')"
                                    :error="form.errors.genre">
                                    <option value="">—</option>
                                    <option v-for="g in genres" :key="g" :value="g">{{ t(`ui.genre_${g}`) }}</option>
                                </BookField>
                            </div>
                        </section>

                        <section class="rounded-boutique border border-edge/60 bg-surface p-4 shadow-boutique-soft sm:p-5">
                            <div class="mb-4 flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-tertiary/10 text-tertiary">
                                    <NavIcon name="feather" :size="20" />
                                </span>
                                <div>
                                    <h2 class="font-serif text-lg text-heading">{{ t('ui.book_notes_title') }}</h2>
                                    <p class="text-xs text-ink-muted">{{ t('ui.book_notes_help') }}</p>
                                </div>
                            </div>

                            <BookField v-model="form.notes" as="textarea" :rows="6"
                                :label="t('ui.notes_placeholder')" :placeholder="t('ui.book_notes_help')"
                                :error="form.errors.notes" />
                        </section>
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <button type="button" @click="destroy"
                        class="inline-flex items-center justify-center gap-2 rounded-pill border border-danger/60 px-4 py-2.5 text-sm font-medium text-danger transition duration-200 hover:bg-danger/10 motion-reduce:transition-none">
                        <NavIcon name="trash" :size="16" />
                        {{ t('ui.delete_book') }}
                    </button>

                    <div class="flex flex-col gap-2 sm:flex-row">
                        <button type="button" @click="readingOpen = true"
                            class="inline-flex items-center justify-center gap-2 rounded-pill border border-secondary/40 bg-secondary/10 px-4 py-2.5 text-sm font-medium text-secondary transition duration-200 hover:bg-secondary/20 motion-reduce:transition-none">
                            <NavIcon name="reading" :size="16" />
                            {{ t('ui.reading_open') }}
                        </button>

                        <button type="submit" :disabled="form.processing"
                            class="inline-flex items-center justify-center gap-2 rounded-pill bg-accent px-5 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong hover:shadow-boutique disabled:cursor-not-allowed disabled:opacity-60 motion-reduce:transition-none">
                            <NavIcon name="check" :size="16" />
                            {{ t('ui.save_changes') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <ReadingLightbox v-if="readingOpen" :book="book" @close="readingOpen = false" />
    </AuthenticatedLayout>
</template>
