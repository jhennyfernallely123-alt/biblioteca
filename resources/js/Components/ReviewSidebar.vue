<script setup>
import { useI18n } from '@/i18n';

defineProps({
    sidebar: { type: Object, required: true },
});

const { t } = useI18n();
</script>

<template>
    <aside class="space-y-5" aria-label="sidebar">
        <section class="rounded-card border border-edge bg-surface p-4 shadow-card">
            <h2 class="mb-3 font-serif text-lg text-accent">{{ t('ui.reviews_sidebar_readers') }}</h2>
            <ul v-if="sidebar.active_readers?.length" class="space-y-2 text-sm">
                <li v-for="reader in sidebar.active_readers" :key="reader.name" class="flex items-center justify-between gap-2 border-b border-edge/40 pb-2 last:border-0">
                    <span class="truncate text-ink">{{ reader.name }}</span>
                    <span class="shrink-0 text-xs text-ink-muted">{{ reader.total }} {{ t('ui.reviews_sidebar_reviews') }} · {{ reader.avg.toFixed(1) }}</span>
                </li>
            </ul>
            <p v-else class="text-sm text-ink-muted">{{ t('ui.reviews_sidebar_empty') }}</p>
        </section>

        <section class="rounded-card border border-edge bg-surface p-4 shadow-card">
            <h2 class="mb-3 font-serif text-lg text-accent">{{ t('ui.reviews_sidebar_trending') }}</h2>
            <ul v-if="sidebar.trending?.length" class="space-y-2 text-sm">
                <li v-for="book in sidebar.trending" :key="book.title" class="flex items-center justify-between gap-2 border-b border-edge/40 pb-2 last:border-0">
                    <span class="truncate text-ink">{{ book.title }}</span>
                    <span class="shrink-0 text-xs text-dorado">{{ book.avg.toFixed(1) }} · {{ book.total }}</span>
                </li>
            </ul>
            <p v-else class="text-sm text-ink-muted">{{ t('ui.reviews_sidebar_empty') }}</p>
        </section>

        <section class="rounded-card border border-edge bg-surface p-4 shadow-card">
            <h2 class="mb-3 font-serif text-lg text-accent">{{ t('ui.reviews_sidebar_activity') }}</h2>
            <ul v-if="sidebar.activity?.length" class="space-y-2 text-sm">
                <li v-for="item in sidebar.activity" :key="item.created_at + item.book" class="border-b border-edge/40 pb-2 last:border-0">
                    <span class="text-ink">{{ item.name }}</span> · <span class="text-dorado">{{ item.rating.toFixed(1) }}</span>
                    <p class="text-xs text-ink-muted">{{ item.book }}</p>
                </li>
            </ul>
            <p v-else class="text-sm text-ink-muted">{{ t('ui.reviews_sidebar_empty') }}</p>
        </section>
    </aside>
</template>
