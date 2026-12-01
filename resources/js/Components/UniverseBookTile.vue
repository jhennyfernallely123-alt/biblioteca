<script setup>
import { useI18n } from '@/i18n';
import NavIcon from '@/Components/NavIcon.vue';
import RatingStars from '@/Components/RatingStars.vue';

defineProps({
    book: { type: Object, required: true },
    order: { type: Number, default: null },
    canAdd: { type: Boolean, default: false },
    adding: { type: Boolean, default: false },
    canManageOrder: { type: Boolean, default: false },
    first: { type: Boolean, default: false },
    last: { type: Boolean, default: false },
});

const emit = defineEmits(['add', 'move-up', 'move-down', 'remove']);

const { t } = useI18n();
</script>

<template>
    <div class="group/book flex flex-col items-center gap-1.5">
        <div class="relative w-full max-w-[140px] pt-3">
            <span
                class="absolute left-1/2 top-0 z-10 flex h-6 w-6 -translate-x-1/2 items-center justify-center rounded-full border border-dorado/60 bg-surface text-[11px] font-semibold tabular-nums text-dorado shadow-soft"
                :title="t('ui.universe_order')">
                {{ order ?? book.reading_order }}
            </span>

            <div
                class="aspect-[2/3] overflow-hidden rounded-xl bg-surface-sunken shadow-boutique-soft ring-1 ring-edge/50 transition duration-300 group-hover/book:-translate-y-1 group-hover/book:shadow-boutique motion-reduce:transform-none motion-reduce:transition-none">
                <img v-if="book.cover_url" :src="book.cover_url" :alt="t('ui.cover_alt', { title: book.title })"
                    class="h-full w-full object-cover" loading="lazy" decoding="async">
                <div v-else class="flex h-full items-center justify-center p-2 text-center font-serif text-sm text-ink">
                    {{ book.title }}
                </div>
            </div>
        </div>

        <p class="line-clamp-2 text-center text-xs font-semibold leading-snug text-ink">{{ book.title }}</p>
        <p class="line-clamp-1 text-center text-[11px] text-ink-muted">
            {{ book.author || t('ui.unknown_author') }}
        </p>

        <RatingStars v-if="book.rating" :model-value="book.rating" :label="t('ui.rating_stars')"
            class="origin-center scale-90" />

        <div v-if="(canAdd && !book.in_library) || canManageOrder" class="flex items-center justify-center gap-1">
            <button v-if="canAdd && !book.in_library" type="button"
                class="flex h-8 w-8 items-center justify-center rounded-full border border-dorado/40 bg-surface text-dorado shadow-soft transition duration-200 hover:border-accent hover:text-accent disabled:cursor-wait disabled:opacity-60 motion-reduce:transition-none"
                :disabled="adding" :aria-label="t('ui.universe_add_to_library')" :title="t('ui.universe_add_to_library')"
                @click="emit('add')">
                <NavIcon name="plus" :size="14" />
            </button>

            <template v-if="canManageOrder">
                <button type="button"
                    class="flex h-7 w-7 items-center justify-center rounded-full border border-edge bg-surface text-ink-muted transition duration-200 hover:border-edge-strong hover:text-ink disabled:cursor-not-allowed disabled:opacity-40 motion-reduce:transition-none"
                    :disabled="first" :aria-label="t('ui.move_up')" :title="t('ui.move_up')"
                    @click="emit('move-up')">
                    <NavIcon name="up" :size="13" />
                </button>
                <button type="button"
                    class="flex h-7 w-7 items-center justify-center rounded-full border border-edge bg-surface text-ink-muted transition duration-200 hover:border-edge-strong hover:text-ink disabled:cursor-not-allowed disabled:opacity-40 motion-reduce:transition-none"
                    :disabled="last" :aria-label="t('ui.move_down')" :title="t('ui.move_down')"
                    @click="emit('move-down')">
                    <NavIcon name="down" :size="13" />
                </button>
                <button type="button"
                    class="flex h-7 w-7 items-center justify-center rounded-full border border-edge bg-surface text-ink-muted transition duration-200 hover:border-danger hover:text-danger motion-reduce:transition-none"
                    :aria-label="t('ui.universe_remove_book')" :title="t('ui.universe_remove_book')"
                    @click="emit('remove')">
                    <NavIcon name="trash" :size="13" />
                </button>
            </template>
        </div>
    </div>
</template>
