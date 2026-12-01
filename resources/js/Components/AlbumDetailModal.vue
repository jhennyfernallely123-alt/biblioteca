<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import CollectibleDetailLayout from './CollectibleDetailLayout.vue';
import LibrarySticker from './LibrarySticker.vue';
import LiteraryEnvelope from './LiteraryEnvelope.vue';
import MagicSparkle from './MagicSparkle.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    show: { type: Boolean, default: false },
    item: { type: Object, default: null },
});

const emit = defineEmits(['close', 'open-card']);

const { t } = useI18n();

const opening = ref(false);
const isCard = computed(() => props.item?.type === 'card');
const rarity = computed(() => (['comun', 'rara', 'epica'].includes(props.item?.rarity) ? props.item.rarity : 'comun'));
const kicker = computed(() => (isCard.value ? t('ui.album_correspondence') : t('ui.album_stickers_kicker')));
const subtitle = computed(() => {
    if (!props.item) return '';

    return isCard.value
        ? t('ui.album_universe_label', { name: props.item.category })
        : (props.item.category ?? '');
});
const quote = computed(() => (isCard.value ? t('ui.album_card_quote') : t('ui.album_sticker_quote')));

let openingTimer = null;

function clearOpeningTimer() {
    if (openingTimer) {
        clearTimeout(openingTimer);
        openingTimer = null;
    }
}

function prefersReducedMotion() {
    return typeof window === 'undefined'
        || typeof window.matchMedia !== 'function'
        || window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function close() {
    clearOpeningTimer();
    opening.value = false;
    emit('close');
}

function openLetter() {
    if (!isCard.value || !props.item || opening.value) {
        return;
    }

    if (prefersReducedMotion()) {
        emit('open-card', props.item.key);
        return;
    }

    opening.value = true;
    openingTimer = setTimeout(() => {
        opening.value = false;
        openingTimer = null;
        emit('open-card', props.item.key);
    }, 1100);
}

watch(() => props.show, (show) => {
    if (!show) {
        clearOpeningTimer();
        opening.value = false;
    }
});

onBeforeUnmount(clearOpeningTimer);
</script>

<template>
    <CollectibleDetailLayout :show="show" :kicker="kicker" :rarity="rarity" :name="item?.name ?? ''"
        :subtitle="subtitle" :quote="quote" @close="close">
        <template #visual>
            <div v-if="isCard" class="relative mt-4 w-full max-w-[300px]" aria-hidden="true">
                <span class="pointer-events-none absolute inset-0 rounded-full border border-dorado/10"></span>
                <span class="pointer-events-none absolute inset-[6%] rounded-full border border-dorado/15"></span>

                <MagicSparkle :size="16" class="absolute -left-2 top-2 text-dorado/80" />
                <MagicSparkle :size="12" class="absolute -right-1 top-8 text-dorado/60" />
                <MagicSparkle :size="20" class="absolute -right-3 bottom-4 text-dorado/75" />
                <MagicSparkle :size="10" class="absolute bottom-1 left-2 text-dorado/50" />

                <div class="relative aspect-[8/5] w-full">
                    <LiteraryEnvelope class="h-full w-full" size="lg" :emblem="item.emblem ?? 'star'"
                        :rarity="rarity" :opening="opening" />
                </div>
            </div>

            <div v-else-if="item" class="relative mt-4 w-full max-w-[300px]" aria-hidden="true">
                <span class="pointer-events-none absolute inset-0 rounded-full border border-dorado/10"></span>
                <span class="pointer-events-none absolute inset-[6%] rounded-full border border-dorado/15"></span>

                <MagicSparkle :size="18" class="absolute left-1 top-4 text-dorado/80" />
                <MagicSparkle :size="12" class="absolute right-1 top-10 text-dorado/60" />
                <MagicSparkle :size="20" class="absolute bottom-7 right-2 text-dorado/75" />
                <MagicSparkle :size="10" class="absolute bottom-2 left-3 text-dorado/50" />

                <div class="relative mx-auto flex aspect-square w-full max-w-[270px] items-center justify-center">
                    <span class="pointer-events-none absolute inset-3 rounded-boutique bg-dorado/15 blur-2xl"></span>

                    <div
                        class="relative flex aspect-square w-full items-center justify-center overflow-hidden rounded-[22px] border border-dorado/35 bg-gradient-to-br from-surface-raised via-surface to-accent-soft/30 p-4 shadow-boutique-soft">
                        <span class="pointer-events-none absolute inset-2.5 rounded-[16px] border border-dorado/15"
                            aria-hidden="true"></span>
                        <LibrarySticker :key="item.key" :sticker="item.key" :size="176" />
                    </div>
                </div>
            </div>
        </template>

        <template #action>
            <button v-if="isCard" type="button" data-open-card
                class="inline-flex w-full items-center justify-center gap-2 rounded-pill bg-accent px-5 py-3 text-sm font-semibold text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong hover:shadow-boutique disabled:cursor-wait disabled:opacity-80 motion-reduce:transition-none"
                :disabled="opening" :aria-busy="opening" @click="openLetter">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                    aria-hidden="true">
                    <path d="M3 10l9-6 9 6" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M5 9v10h14V9" stroke-linejoin="round" />
                    <path d="M5 19l5.5-5M19 19l-5.5-5" stroke-linecap="round" />
                </svg>
                {{ t('ui.cards_open_letter') }}
            </button>

            <button v-else-if="item" type="button"
                class="inline-flex w-full items-center justify-center gap-2 rounded-pill bg-accent px-5 py-3 text-sm font-semibold text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong hover:shadow-boutique motion-reduce:transition-none"
                @click="close">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path d="M5 12l5 5L20 7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                {{ t('ui.album_understood') }}
            </button>
        </template>
    </CollectibleDetailLayout>
</template>
