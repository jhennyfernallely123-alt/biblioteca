<script setup>
import { usePage } from '@inertiajs/vue3';
import { useI18n } from '@/i18n';

defineProps({
    sidebar: { type: Object, required: true },
});

const { t } = useI18n();
const page = usePage();

function initial(name) {
    return (name?.trim()?.charAt(0) ?? '?').toUpperCase();
}

function formatDate(value) {
    if (!value) return '';

    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '';

    return new Intl.DateTimeFormat(page.props.locale ?? 'es', {
        day: 'numeric',
        month: 'short',
    }).format(date);
}
</script>

<template>
    <aside class="min-w-0 space-y-4" aria-label="sidebar">
        <section
            class="rounded-boutique border border-edge/60 bg-gradient-to-br from-surface via-surface to-accent-soft/20 p-4 shadow-boutique-soft">
            <div class="flex items-center gap-3">
                <span
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent ring-1 ring-dorado/20">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.6" aria-hidden="true">
                        <circle cx="9" cy="8" r="3" />
                        <path d="M3.5 19a5.5 5.5 0 0 1 11 0M16 5.5a3 3 0 0 1 0 5.8M17.5 13.5a5.5 5.5 0 0 1 3 5"
                            stroke-linecap="round" />
                    </svg>
                </span>
                <h2 class="font-serif text-lg text-heading">{{ t('ui.reviews_sidebar_readers') }}</h2>
            </div>

            <div class="mt-3 border-t border-edge/50 pt-3">
                <ul v-if="sidebar.active_readers?.length" class="space-y-2.5">
                    <li v-for="reader in sidebar.active_readers" :key="reader.name"
                        class="flex min-w-0 items-center gap-2.5">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-accent-soft font-serif text-xs font-semibold text-accent"
                            aria-hidden="true">
                            {{ initial(reader.name) }}
                        </span>
                        <span class="min-w-0 flex-1 truncate text-sm text-ink">{{ reader.name }}</span>
                        <span class="shrink-0 text-[11px] tabular-nums text-ink-muted">
                            {{ reader.total }} {{ t('ui.reviews_sidebar_reviews') }} · {{ reader.avg.toFixed(1) }}
                        </span>
                    </li>
                </ul>
                <p v-else class="text-sm leading-relaxed text-ink-muted">
                    {{ t('ui.reviews_sidebar_readers_empty') }}
                </p>
            </div>
        </section>

        <section
            class="rounded-boutique border border-edge/60 bg-gradient-to-br from-surface via-surface to-tertiary/10 p-4 shadow-boutique-soft">
            <div class="flex items-center gap-3">
                <span
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-tertiary/10 text-tertiary ring-1 ring-tertiary/20">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" aria-hidden="true">
                        <path d="M4 17l5-5 3 3 7-8" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M14 7h5v5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <h2 class="font-serif text-lg text-heading">{{ t('ui.reviews_sidebar_trending') }}</h2>
            </div>

            <div class="mt-3 border-t border-edge/50 pt-3">
                <ul v-if="sidebar.trending?.length" class="space-y-2.5">
                    <li v-for="book in sidebar.trending" :key="book.title" class="flex min-w-0 items-center gap-2.5">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-tertiary/10 text-tertiary"
                            aria-hidden="true">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M5 19V5M5 19h14" stroke-linecap="round" />
                                <path d="M9 15l3-4 3 2 5-7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1 truncate text-sm text-ink">{{ book.title }}</span>
                        <span class="shrink-0 text-[11px] tabular-nums text-dorado">
                            {{ book.avg.toFixed(1) }} · {{ book.total }}
                        </span>
                    </li>
                </ul>
                <p v-else class="text-sm leading-relaxed text-ink-muted">
                    {{ t('ui.reviews_sidebar_trending_empty') }}
                </p>
            </div>
        </section>

        <section
            class="rounded-boutique border border-edge/60 bg-gradient-to-br from-surface via-surface to-salvia/10 p-4 shadow-boutique-soft">
            <div class="flex items-center gap-3">
                <span
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-salvia/15 text-salvia ring-1 ring-salvia/20">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.6" aria-hidden="true">
                        <circle cx="12" cy="12" r="8" />
                        <path d="M12 7v5l3 2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <h2 class="font-serif text-lg text-heading">{{ t('ui.reviews_sidebar_activity') }}</h2>
            </div>

            <div class="mt-3 border-t border-edge/50 pt-3">
                <ul v-if="sidebar.activity?.length" class="space-y-2.5">
                    <li v-for="item in sidebar.activity" :key="item.created_at + item.book" class="min-w-0">
                        <div class="flex min-w-0 items-center gap-2">
                            <span class="truncate text-sm text-ink">{{ item.name }}</span>
                            <span class="shrink-0 text-[11px] tabular-nums text-dorado">{{ item.rating.toFixed(1) }}</span>
                            <time v-if="formatDate(item.created_at)" :datetime="item.created_at"
                                class="ml-auto shrink-0 text-[10px] text-ink-soft">
                                {{ formatDate(item.created_at) }}
                            </time>
                        </div>
                        <p class="mt-0.5 truncate text-xs text-ink-muted">{{ item.book }}</p>
                    </li>
                </ul>
                <p v-else class="text-sm leading-relaxed text-ink-muted">
                    {{ t('ui.reviews_sidebar_activity_empty') }}
                </p>
            </div>
        </section>
    </aside>
</template>
