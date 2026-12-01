<script setup>
import { useI18n } from '@/i18n';

defineProps({
    genres: { type: Array, default: () => [] },
});

const tab = defineModel('tab', { type: String, default: 'all' });
const query = defineModel('query', { type: String, default: '' });
const genre = defineModel('genre', { type: String, default: '' });
const sort = defineModel('sort', { type: String, default: 'recent' });

const emit = defineEmits(['apply']);

const { t } = useI18n();

const tabs = [
    { key: 'all', label: 'ui.reviews_tab_all', icon: 'all' },
    { key: 'mine', label: 'ui.reviews_tab_mine', icon: 'mine' },
    { key: 'community', label: 'ui.reviews_tab_community', icon: 'community' },
];

function selectTab(key) {
    tab.value = key;
    emit('apply');
}
</script>

<template>
    <div class="rounded-boutique border border-edge/60 bg-surface/80 p-3 shadow-boutique-soft backdrop-blur-sm sm:p-4">
        <div class="grid grid-cols-3 gap-1 rounded-pill bg-surface-sunken/70 p-1" role="group"
            :aria-label="t('ui.reviews_filter_group')">
            <button v-for="option in tabs" :key="option.key" type="button" :data-review-tab="option.key"
                :aria-pressed="tab === option.key"
                class="inline-flex min-w-0 items-center justify-center gap-1.5 rounded-pill px-1.5 py-2 text-[10px] font-medium transition duration-200 motion-reduce:transition-none sm:gap-2 sm:px-2 sm:text-sm"
                :class="tab === option.key
                    ? 'bg-accent text-on-accent shadow-glow-accent'
                    : 'text-ink-muted hover:bg-surface-raised hover:text-ink'"
                @click="selectTab(option.key)">
                <svg v-if="option.icon === 'all'" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <rect x="4" y="4" width="6" height="6" rx="1.5" />
                    <rect x="14" y="4" width="6" height="6" rx="1.5" />
                    <rect x="4" y="14" width="6" height="6" rx="1.5" />
                    <rect x="14" y="14" width="6" height="6" rx="1.5" />
                </svg>
                <svg v-else-if="option.icon === 'mine'" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path d="M12 20s-7-4.4-7-9.3A4.1 4.1 0 0 1 12 7a4.1 4.1 0 0 1 7 3.7C19 15.6 12 20 12 20Z"
                        stroke-linejoin="round" />
                </svg>
                <svg v-else class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.6" aria-hidden="true">
                    <circle cx="9" cy="8" r="3" />
                    <path d="M3.5 19a5.5 5.5 0 0 1 11 0M16 5.5a3 3 0 0 1 0 5.8M17.5 13.5a5.5 5.5 0 0 1 3 5"
                        stroke-linecap="round" />
                </svg>
                <span class="whitespace-nowrap">{{ t(option.label) }}</span>
            </button>
        </div>

        <div class="mt-3 grid min-w-0 gap-2 sm:grid-cols-[minmax(0,1fr)_10.5rem_10.5rem]">
            <label class="relative block min-w-0">
                <span class="sr-only">{{ t('ui.reviews_search_aria') }}</span>
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-soft"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <circle cx="10.5" cy="10.5" r="6.5" />
                    <path d="M20 20l-4.5-4.5" stroke-linecap="round" />
                </svg>
                <input v-model="query" data-review-search type="search" :placeholder="t('ui.reviews_search')"
                    class="w-full min-w-0 rounded-pill border border-edge/70 bg-surface py-2.5 pl-10 pr-4 text-sm text-ink shadow-soft transition duration-200 placeholder:text-ink-soft focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 motion-reduce:transition-none"
                    @keydown.enter.prevent="emit('apply')">
            </label>

            <label class="relative block min-w-0">
                <span class="sr-only">{{ t('ui.reviews_genre') }}</span>
                <select v-model="genre" data-review-genre-filter
                    class="w-full appearance-none rounded-pill border border-edge/70 bg-surface py-2.5 pl-3.5 pr-9 text-sm text-ink shadow-soft transition duration-200 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 motion-reduce:transition-none"
                    @change="emit('apply')">
                    <option value="">{{ t('ui.reviews_genre') }}</option>
                    <option v-for="g in genres" :key="g" :value="g">{{ t(`ui.genre_${g}`) }}</option>
                </select>
                <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-soft"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </label>

            <label class="relative block min-w-0">
                <span class="sr-only">{{ t('ui.reviews_sort_label') }}</span>
                <select v-model="sort" data-review-sort
                    class="w-full appearance-none rounded-pill border border-edge/70 bg-surface py-2.5 pl-3.5 pr-9 text-sm text-ink shadow-soft transition duration-200 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 motion-reduce:transition-none"
                    @change="emit('apply')">
                    <option value="recent">{{ t('ui.reviews_sort_recent') }}</option>
                    <option value="top">{{ t('ui.reviews_sort_top') }}</option>
                </select>
                <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-soft"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </label>
        </div>
    </div>
</template>
