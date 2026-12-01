<script setup>
import { computed } from 'vue';
import LibrarySticker from './LibrarySticker.vue';
import LiteraryEnvelope from './LiteraryEnvelope.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    item: { type: Object, required: true },
});

const { t } = useI18n();

const isCard = computed(() => props.item.type === 'card');
const isLocked = computed(() => !props.item.unlocked);
const rarity = computed(() => (['comun', 'rara', 'epica'].includes(props.item.rarity) ? props.item.rarity : 'comun'));
const rarityLabel = computed(() => t(`ui.album_rarity_${rarity.value}`));
</script>

<template>
    <button v-if="isCard && !isLocked" type="button" class="album-card card-envelope" :data-rarity="rarity"
        :aria-label="item.name" @click="$emit('click')">
        <span class="album-card__topline">
            <span class="album-card__rarity">
                <span class="album-card__rarity-dot" aria-hidden="true"></span>
                {{ rarityLabel }}
            </span>
            <span v-if="item.copies > 1" class="album-card__copies">
                {{ t('ui.cards_copies', { count: item.copies }) }}
            </span>
        </span>

        <LiteraryEnvelope class="album-card__envelope" aria-hidden="true" :emblem="item.emblem ?? 'star'"
            :rarity="rarity" />

        <span class="album-card__body">
            <span class="album-card__name">{{ item.name }}</span>
            <span class="album-card__family">{{ item.familyLabel ?? item.category }}</span>
        </span>
    </button>

    <div v-else-if="isCard" class="album-card album-card--locked card-back" aria-disabled="true"
        :title="t('ui.album_locked')">
        <span class="album-card__topline">
            <span class="album-card__rarity album-card__rarity--locked">
                <span class="album-card__rarity-dot" aria-hidden="true"></span>
                {{ t('ui.album_locked') }}
            </span>
        </span>

        <LiteraryEnvelope class="album-card__envelope" aria-hidden="true" locked />

        <span class="album-card__body">
            <span class="album-card__name">{{ t('ui.album_card_mystery') }}</span>
            <span class="album-card__family">{{ t('ui.cards_locked') }}</span>
        </span>
    </div>

    <button v-else-if="!isLocked" type="button" class="album-sticker" :data-rarity="rarity"
        :aria-label="item.name" @click="$emit('click')">
        <span class="album-sticker__plate">
            <LibrarySticker :sticker="item.key" :size="96" />
        </span>
        <span class="album-sticker__body">
            <span class="album-sticker__name">{{ item.name }}</span>
            <span class="album-sticker__meta">
                <span class="album-sticker__rarity">
                    <span class="album-sticker__rarity-dot" aria-hidden="true"></span>
                    {{ rarityLabel }}
                </span>
                <span class="album-sticker__status">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path d="M5 12l5 5L20 7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    {{ t('ui.album_acquired') }}
                </span>
            </span>
        </span>
    </button>

    <div v-else class="album-sticker album-sticker--locked" aria-disabled="true" :title="t('ui.album_locked')">
        <span class="album-sticker__plate album-sticker__plate--locked">
            <LibrarySticker :sticker="item.key" :size="96" locked />
        </span>
        <span class="album-sticker__body">
            <span class="album-sticker__name">{{ t('ui.album_sticker_mystery') }}</span>
            <span class="album-sticker__meta">
                <span class="album-sticker__rarity album-sticker__rarity--locked">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        aria-hidden="true">
                        <rect x="5" y="10" width="14" height="10" rx="2" />
                        <path d="M8 10V7a4 4 0 0 1 8 0v3" stroke-linecap="round" />
                    </svg>
                    {{ t('ui.album_locked') }}
                </span>
            </span>
        </span>
    </div>
</template>

<style scoped>
.album-card.card-envelope,
.album-card.card-back {
    --album-rarity: var(--color-salvia);
    --album-text: var(--color-tinta);
    --album-text-muted: color-mix(in srgb, var(--color-tinta) 62%, transparent);
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: stretch;
    justify-content: flex-start;
    gap: 0.55rem;
    width: 100%;
    min-height: 236px;
    overflow: hidden;
    border: 1px solid color-mix(in srgb, var(--color-dorado) 45%, transparent);
    border-radius: 22px;
    padding: 0.9rem 0.95rem 1rem;
    color: var(--album-text);
    text-align: left;
    background:
        radial-gradient(circle at 16% 10%, color-mix(in srgb, var(--color-crema) 65%, transparent), transparent 42%),
        repeating-linear-gradient(0deg, transparent 0 4px, color-mix(in srgb, var(--color-madera) 3%, transparent) 4px 5px),
        linear-gradient(165deg, var(--color-crema), color-mix(in srgb, var(--color-pergamino) 78%, var(--color-dorado) 22%));
    box-shadow:
        inset 0 1px 0 color-mix(in srgb, var(--color-crema) 70%, transparent),
        0 18px 32px -24px color-mix(in srgb, var(--color-scrim) 60%, transparent);
    transition: transform 250ms ease, box-shadow 250ms ease, border-color 250ms ease;
}

.album-card:not(.album-card--locked) {
    cursor: pointer;
}

.album-card[data-rarity='rara'] {
    --album-rarity: var(--color-tertiary);
    border-color: color-mix(in srgb, var(--color-tertiary) 42%, transparent);
}

.album-card[data-rarity='epica'] {
    --album-rarity: var(--color-dorado);
    border-color: color-mix(in srgb, var(--color-dorado) 72%, transparent);
    box-shadow:
        inset 0 1px 0 color-mix(in srgb, var(--color-dorado) 24%, transparent),
        0 18px 32px -24px color-mix(in srgb, var(--color-scrim) 60%, transparent),
        0 0 26px -16px var(--color-dorado);
}

.album-card__topline {
    position: relative;
    z-index: 3;
    display: flex;
    min-height: 20px;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
}

.album-card__rarity {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    max-width: 100%;
    overflow: hidden;
    padding: 0.2rem 0.5rem;
    border: 1px solid color-mix(in srgb, var(--album-rarity) 34%, transparent);
    border-radius: 999px;
    background: color-mix(in srgb, var(--album-rarity) 13%, transparent);
    color: color-mix(in srgb, var(--album-rarity) 62%, var(--album-text));
    font-size: 0.58rem;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    white-space: nowrap;
}

.album-card__rarity--locked {
    --album-rarity: var(--color-dorado);
    color: var(--album-text-muted);
}

.album-card__rarity-dot {
    width: 5px;
    height: 5px;
    flex: 0 0 auto;
    border-radius: 999px;
    background: var(--album-rarity);
    box-shadow: 0 0 6px color-mix(in srgb, var(--album-rarity) 65%, transparent);
}

.album-card__copies {
    flex: 0 0 auto;
    color: var(--album-text-muted);
    font-family: var(--font-serif);
    font-size: 0.7rem;
}

.album-card__envelope {
    position: relative;
    z-index: 1;
    flex: 1 1 auto;
    min-height: 108px;
    margin: 0.1rem 0.05rem 0;
}

.album-card__body {
    position: relative;
    z-index: 3;
    display: flex;
    min-width: 0;
    flex-direction: column;
    gap: 0.15rem;
    text-align: center;
}

.album-card__name {
    display: -webkit-box;
    overflow: hidden;
    color: var(--album-text);
    font-family: var(--font-serif);
    font-size: 1.06rem;
    font-weight: 600;
    line-height: 1.12;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
}

.album-card__family {
    overflow: hidden;
    color: var(--album-text-muted);
    font-size: 0.64rem;
    letter-spacing: 0.14em;
    text-overflow: ellipsis;
    text-transform: uppercase;
    white-space: nowrap;
}

.album-card--locked {
    border-color: color-mix(in srgb, var(--color-dorado) 32%, transparent);
    background:
        radial-gradient(circle at 18% 12%, color-mix(in srgb, var(--color-crema) 55%, transparent), transparent 45%),
        repeating-linear-gradient(0deg, transparent 0 4px, color-mix(in srgb, var(--color-madera) 3%, transparent) 4px 5px),
        linear-gradient(165deg, color-mix(in srgb, var(--color-crema) 88%, var(--color-surface)), color-mix(in srgb, var(--color-pergamino) 88%, var(--color-dorado) 12%));
    box-shadow:
        inset 0 1px 0 color-mix(in srgb, var(--color-crema) 65%, transparent),
        0 14px 28px -24px color-mix(in srgb, var(--color-scrim) 55%, transparent);
}

.album-card--locked .album-card__family {
    letter-spacing: 0.02em;
    text-transform: none;
    font-size: 0.76rem;
}

.album-sticker {
    --album-rarity: var(--color-salvia);
    --album-text: var(--color-tinta);
    --album-text-muted: color-mix(in srgb, var(--color-tinta) 58%, transparent);
    position: relative;
    display: flex;
    aspect-ratio: 1 / 1;
    width: 100%;
    min-width: 0;
    flex-direction: column;
    gap: 0.35rem;
    overflow: hidden;
    border: 1px solid color-mix(in srgb, var(--color-dorado) 35%, transparent);
    border-radius: 20px;
    padding: 0.65rem;
    color: var(--album-text);
    text-align: center;
    background: linear-gradient(160deg, var(--color-surface), color-mix(in srgb, var(--color-surface-raised) 88%, var(--color-crema) 12%));
    box-shadow:
        inset 0 1px 0 color-mix(in srgb, var(--color-surface) 70%, transparent),
        0 12px 22px -20px color-mix(in srgb, var(--color-scrim) 50%, transparent);
    transition: transform 250ms ease, box-shadow 250ms ease, border-color 250ms ease;
}

.album-sticker:not(.album-sticker--locked) {
    cursor: pointer;
}

.album-sticker[data-rarity='rara'] {
    --album-rarity: var(--color-tertiary);
    border-color: color-mix(in srgb, var(--color-tertiary) 38%, transparent);
}

.album-sticker[data-rarity='epica'] {
    --album-rarity: var(--color-dorado);
    border-color: color-mix(in srgb, var(--color-dorado) 68%, transparent);
    box-shadow:
        inset 0 1px 0 color-mix(in srgb, var(--color-dorado) 18%, transparent),
        0 14px 24px -20px color-mix(in srgb, var(--color-scrim) 50%, transparent),
        0 0 22px -16px var(--color-dorado);
}

.album-sticker__plate {
    display: flex;
    min-height: 0;
    flex: 1 1 auto;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 15px;
    background:
        radial-gradient(circle at 50% 42%, color-mix(in srgb, var(--color-crema) 58%, var(--color-surface)), color-mix(in srgb, var(--color-surface-sunken) 76%, var(--color-crema) 24%));
    box-shadow: inset 0 0 0 1px color-mix(in srgb, var(--color-dorado) 14%, transparent);
}

.album-sticker__plate :deep(.library-sticker) {
    transition: transform 250ms ease;
}

.album-sticker__body {
    display: flex;
    min-width: 0;
    flex-direction: column;
    gap: 0.1rem;
}

.album-sticker__name {
    overflow: hidden;
    color: var(--album-text);
    font-family: var(--font-serif);
    font-size: 0.86rem;
    font-weight: 600;
    line-height: 1.1;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.album-sticker__meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 0.2rem 0.45rem;
    font-size: 0.58rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.album-sticker__rarity,
.album-sticker__status {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}

.album-sticker__rarity {
    color: color-mix(in srgb, var(--album-rarity) 65%, var(--album-text));
    font-weight: 600;
}

.album-sticker__rarity-dot {
    width: 4px;
    height: 4px;
    border-radius: 999px;
    background: var(--album-rarity);
    box-shadow: 0 0 5px color-mix(in srgb, var(--album-rarity) 65%, transparent);
}

.album-sticker__status {
    color: var(--color-success);
}

.album-sticker__rarity--locked {
    color: var(--album-text-muted);
    font-weight: 500;
}

.album-sticker--locked {
    border-color: color-mix(in srgb, var(--color-edge) 80%, var(--color-dorado) 20%);
    background: linear-gradient(160deg, color-mix(in srgb, var(--color-surface) 92%, var(--color-crema) 8%), var(--color-surface-raised));
    box-shadow: none;
}

.album-sticker--locked .album-sticker__plate {
    background:
        radial-gradient(circle at 50% 42%, color-mix(in srgb, var(--color-surface) 70%, var(--color-crema) 30%), var(--color-surface-sunken));
    box-shadow: inset 0 0 0 1px color-mix(in srgb, var(--color-edge) 70%, transparent);
}

.album-sticker[data-rarity='epica']::after {
    content: '';
    position: absolute;
    top: 9px;
    right: 10px;
    width: 7px;
    height: 7px;
    background: var(--color-dorado);
    clip-path: polygon(50% 0, 61% 39%, 100% 50%, 61% 61%, 50% 100%, 39% 61%, 0 50%, 39% 39%);
    opacity: 0.8;
    box-shadow: 0 0 9px var(--color-dorado);
}

@media (prefers-reduced-motion: no-preference) {
    .album-card:not(.album-card--locked):hover {
        transform: translateY(-4px);
        border-color: color-mix(in srgb, var(--album-rarity) 55%, var(--color-dorado));
        box-shadow:
            inset 0 1px 0 color-mix(in srgb, var(--color-crema) 55%, transparent),
            0 24px 38px -26px color-mix(in srgb, var(--color-scrim) 62%, transparent),
            0 0 24px -18px var(--album-rarity);
    }

    .album-card:not(.album-card--locked):hover :deep(.literary-envelope__flap) {
        translate: 0 -3px;
    }

    .album-card:not(.album-card--locked):hover :deep(.card-envelope__seal) {
        transform: scale(1.05);
        box-shadow:
            inset 0 2px 5px color-mix(in srgb, var(--color-crema) 30%, transparent),
            inset 0 -5px 8px color-mix(in srgb, var(--color-scrim) 30%, transparent),
            0 9px 18px color-mix(in srgb, var(--color-scrim) 32%, transparent);
    }

    .album-sticker:not(.album-sticker--locked):hover {
        transform: translateY(-3px) scale(1.01);
        border-color: color-mix(in srgb, var(--album-rarity) 52%, var(--color-dorado));
        box-shadow:
            inset 0 1px 0 color-mix(in srgb, var(--color-surface) 70%, transparent),
            0 18px 28px -22px color-mix(in srgb, var(--color-scrim) 55%, transparent),
            0 0 20px -16px var(--album-rarity);
    }

    .album-sticker:not(.album-sticker--locked):hover :deep(.library-sticker) {
        transform: scale(1.05) rotate(-1deg);
    }
}

</style>

<style>
:root[data-theme='dark'] .album-card.card-envelope,
:root[data-theme='dark'] .album-card.card-back {
    --album-text: var(--color-ink);
    --album-text-muted: var(--color-ink-muted);
    background:
        radial-gradient(circle at 16% 10%, color-mix(in srgb, var(--color-dorado) 10%, transparent), transparent 45%),
        repeating-linear-gradient(0deg, transparent 0 4px, color-mix(in srgb, var(--color-dorado) 3%, transparent) 4px 5px),
        linear-gradient(165deg, var(--color-surface), color-mix(in srgb, var(--color-surface-raised) 82%, var(--color-dorado) 10%));
    border-color: color-mix(in srgb, var(--color-dorado) 30%, transparent);
    box-shadow:
        inset 0 1px 0 color-mix(in srgb, var(--color-dorado) 14%, transparent),
        0 22px 38px -28px var(--color-scrim);
}

:root[data-theme='dark'] .album-card.album-card--locked {
    background:
        radial-gradient(circle at 18% 12%, color-mix(in srgb, var(--color-dorado) 8%, transparent), transparent 45%),
        repeating-linear-gradient(0deg, transparent 0 4px, color-mix(in srgb, var(--color-dorado) 3%, transparent) 4px 5px),
        linear-gradient(165deg, var(--color-surface-raised), var(--color-surface-sunken));
}

:root[data-theme='dark'] .album-sticker {
    --album-text: var(--color-ink);
    --album-text-muted: var(--color-ink-muted);
    background: linear-gradient(160deg, var(--color-surface), var(--color-surface-raised));
}

:root[data-theme='dark'] .album-sticker__plate {
    background:
        radial-gradient(circle at 50% 42%, color-mix(in srgb, var(--color-dorado) 8%, var(--color-surface-raised)), var(--color-surface-sunken));
}

:root[data-theme='dark'] .album-sticker--locked {
    background: linear-gradient(160deg, var(--color-surface), var(--color-surface-sunken));
}
</style>
