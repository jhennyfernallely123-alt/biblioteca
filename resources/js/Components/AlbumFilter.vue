<script setup>
import { useI18n } from '@/i18n';

defineProps({
    active: { type: String, required: true },
});

const emit = defineEmits(['update:active']);

const { t } = useI18n();

const categories = [
    { key: 'all', label: 'ui.album_filter_all', icon: 'all' },
    { key: 'card', label: 'ui.album_filter_card', icon: 'card' },
    { key: 'sticker', label: 'ui.album_filter_sticker', icon: 'sticker' },
];
</script>

<template>
    <div class="flex w-full justify-center sm:justify-start" role="group" :aria-label="t('ui.album_filter_group')">
        <div
            class="inline-flex w-full max-w-md gap-1 rounded-pill border border-edge/70 bg-surface/85 p-1 shadow-boutique-soft backdrop-blur-sm">
            <button v-for="category in categories" :key="category.key" type="button"
                class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-pill px-2.5 py-2 text-xs font-medium transition duration-200 motion-reduce:transition-none sm:px-3 sm:text-sm"
                :class="active === category.key
                    ? 'bg-accent text-on-accent shadow-glow-accent'
                    : 'text-ink-muted hover:bg-surface-raised hover:text-ink'"
                :aria-pressed="active === category.key" @click="emit('update:active', category.key)">
                <svg v-if="category.icon === 'all'" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <rect x="4" y="4" width="6" height="6" rx="1.5" />
                    <rect x="14" y="4" width="6" height="6" rx="1.5" />
                    <rect x="4" y="14" width="6" height="6" rx="1.5" />
                    <rect x="14" y="14" width="6" height="6" rx="1.5" />
                </svg>
                <svg v-else-if="category.icon === 'card'" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <rect x="3" y="6" width="18" height="12" rx="2" />
                    <path d="M3 7l9 6 9-6" stroke-linejoin="round" />
                </svg>
                <svg v-else class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.6" aria-hidden="true">
                    <path d="M12 3l2 6 6 2-6 2-2 6-2-6-6-2 6-2 2-6Z" stroke-linejoin="round" />
                </svg>
                <span>{{ t(category.label) }}</span>
            </button>
        </div>
    </div>
</template>
