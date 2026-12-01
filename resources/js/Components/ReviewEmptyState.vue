<script setup>
import { computed } from 'vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    mode: { type: String, default: 'all' },
});

const { t } = useI18n();

const copy = computed(() => {
    const keys = {
        mine: ['ui.reviews_empty_mine_title', 'ui.reviews_empty_mine_help'],
        community: ['ui.reviews_empty_community_title', 'ui.reviews_empty_community_help'],
        search: ['ui.reviews_empty_search_title', 'ui.reviews_empty_search_help'],
        all: ['ui.reviews_empty_title', 'ui.reviews_empty_help'],
    }[props.mode] ?? ['ui.reviews_empty_title', 'ui.reviews_empty_help'];

    return { title: t(keys[0]), help: t(keys[1]) };
});
</script>

<template>
    <div
        class="flex flex-col items-center justify-center rounded-boutique border border-dashed border-dorado/30 bg-gradient-to-br from-accent-soft/25 via-surface to-surface-raised px-5 py-8 text-center shadow-boutique-soft sm:px-8">
        <h2 class="font-serif text-2xl text-heading">{{ copy.title }}</h2>
        <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-ink-muted">{{ copy.help }}</p>

        <p class="mt-4 text-[10px] uppercase tracking-[0.18em] text-ink-soft">
            {{ t('ui.reviews_empty_note') }}
        </p>
    </div>
</template>
