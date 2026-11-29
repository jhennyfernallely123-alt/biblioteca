<script setup>
import { computed } from 'vue';
import CardEmblem from './CardEmblem.vue';
import LibrarySticker from './LibrarySticker.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    item: { type: Object, required: true },
});

const { t } = useI18n();

const isCard = computed(() => props.item.type === 'card');
const isLocked = computed(() => !props.item.unlocked);
</script>

<template>
    <button
        v-if="isCard && !isLocked"
        type="button"
        class="card-envelope flex min-h-44 w-full flex-col items-center justify-end gap-1 px-3 pb-4 pt-14 text-center text-tinta"
        :aria-label="item.name"
        @click="$emit('click')"
    >
        <span class="card-envelope__flap" aria-hidden="true"></span>
        <span class="card-envelope__seal">
            <CardEmblem :name="item.emblem ?? 'star'" :size="28" class="text-pergamino" />
        </span>
        <span class="font-serif text-sm leading-tight">{{ item.name }}</span>
        <span class="text-xs text-ink-muted">{{ item.familyLabel ?? item.category }}</span>
        <span v-if="item.copies > 1" class="font-serif text-xs text-dorado">
            {{ t('ui.cards_copies', { count: item.copies }) }}
        </span>
    </button>

    <div
        v-else-if="isCard"
        class="card-back flex min-h-44 w-full flex-col items-center justify-center gap-2 rounded-control border border-edge p-3 text-center"
        aria-disabled="true"
        :title="t('ui.album_locked')"
    >
        <span class="card-monogram h-10 w-10 text-lg" aria-hidden="true">?</span>
        <span class="text-sm text-ink-muted">{{ t('ui.cards_locked') }}</span>
    </div>

    <button
        v-else-if="!isLocked"
        type="button"
        class="flex w-full flex-col items-center gap-1 rounded-card border border-edge bg-surface/80 p-2 text-center"
        :aria-label="item.name"
        @click="$emit('click')"
    >
        <LibrarySticker :sticker="item.key" :size="96" />
        <span class="text-xs leading-tight text-ink">{{ item.name }}</span>
    </button>

    <div
        v-else
        class="flex w-full flex-col items-center gap-1 rounded-card border border-edge bg-surface/80 p-2 text-center"
        aria-disabled="true"
        :title="t('ui.album_locked')"
    >
        <LibrarySticker :sticker="item.key" :size="96" locked />
        <span class="text-xs leading-tight text-ink-muted">{{ t('ui.sticker_locked') }}</span>
    </div>
</template>
