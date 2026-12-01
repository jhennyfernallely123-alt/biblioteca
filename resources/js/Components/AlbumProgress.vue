<script setup>
import { computed } from 'vue';
import { useI18n } from '@/i18n';
import NavIcon from '@/Components/NavIcon.vue';

const props = defineProps({
    progress: { type: Object, required: true },
});

const { t } = useI18n();

const rarities = computed(() => [
    { key: 'comun', label: t('ui.album_rarity_comun'), count: Number(props.progress.byRarity?.comun ?? 0) },
    { key: 'rara', label: t('ui.album_rarity_rara'), count: Number(props.progress.byRarity?.rara ?? 0) },
    { key: 'epica', label: t('ui.album_rarity_epica'), count: Number(props.progress.byRarity?.epica ?? 0) },
]);
</script>

<template>
    <article
        class="relative overflow-hidden rounded-boutique border border-dorado/30 bg-gradient-to-br from-accent-soft/55 via-surface to-surface-raised p-5 shadow-boutique-soft sm:p-6">
        <span class="pointer-events-none absolute -right-16 -top-20 h-52 w-52 rounded-full bg-dorado/10 blur-3xl"
            aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-24 left-1/3 h-44 w-44 rounded-full bg-tertiary/5 blur-3xl"
            aria-hidden="true"></span>

        <div class="relative">
            <div class="flex items-start gap-3">
                <span
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-surface/80 text-accent ring-1 ring-dorado/30">
                    <NavIcon name="decorations" :size="21" />
                </span>
                <div class="min-w-0">
                    <h2 class="font-serif text-xl text-heading">{{ t('ui.album_progress_title') }}</h2>
                    <p class="text-xs text-ink-muted">{{ t('ui.album_progress_help') }}</p>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-3 gap-2 sm:gap-3">
                <div v-for="rarity in rarities" :key="rarity.key"
                    class="flex flex-col items-center gap-1 rounded-xl border px-2 py-2.5 text-center"
                    :class="{
                        'border-salvia/30 bg-salvia/10': rarity.key === 'comun',
                        'border-tertiary/25 bg-tertiary/10': rarity.key === 'rara',
                        'border-dorado/35 bg-dorado/10': rarity.key === 'epica',
                    }">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full"
                        :class="{
                            'bg-salvia/15 text-salvia': rarity.key === 'comun',
                            'bg-tertiary/10 text-tertiary': rarity.key === 'rara',
                            'bg-dorado/15 text-dorado': rarity.key === 'epica',
                        }">
                        <svg v-if="rarity.key === 'comun'" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path d="M6 3h12l3 6-9 12L3 9l3-6Z" stroke-linejoin="round" />
                            <path d="M3 9h18M9 3l3 18M15 3l-3 18" stroke-linejoin="round" />
                        </svg>
                        <svg v-else-if="rarity.key === 'rara'" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path d="M12 3l2 6 6 2-6 2-2 6-2-6-6-2 6-2 2-6Z" stroke-linejoin="round" />
                            <path d="M19 17l.7 2.3L22 20l-2.3.7L19 23l-.7-2.3L16 20l2.3-.7L19 17Z"
                                stroke-linejoin="round" />
                        </svg>
                        <svg v-else class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6" aria-hidden="true">
                            <path d="M4 8l4 4 4-7 4 7 4-4v9H4V8Z" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <p class="font-serif text-lg leading-none text-ink">{{ rarity.count }}</p>
                    <p class="text-[9px] font-medium uppercase tracking-[0.14em] text-ink-muted">{{ rarity.label }}</p>
                </div>
            </div>
        </div>
    </article>
</template>
