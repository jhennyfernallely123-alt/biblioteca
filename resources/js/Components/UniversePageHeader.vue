<script setup>
import { Link } from '@inertiajs/vue3';
import { useI18n } from '@/i18n';
import NavIcon from '@/Components/NavIcon.vue';

defineProps({
    title: { type: String, required: true },
    subtitle: { type: String, required: true },
    backHref: { type: String, required: true },
});

const { t } = useI18n();
</script>

<template>
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] uppercase tracking-[0.28em] text-dorado">{{ t('ui.universes_kicker') }}</p>
            <h1 class="mt-1 font-serif text-3xl text-heading sm:text-4xl">{{ title }}</h1>
            <p class="mt-1 text-sm text-ink-muted">{{ subtitle }}</p>
        </div>
        <Link :href="backHref"
            class="inline-flex items-center gap-2 self-end rounded-pill border border-edge bg-surface px-4 py-2.5 text-sm font-medium text-ink transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none">
            <NavIcon name="back" :size="16" />
            {{ t('ui.back') }}
        </Link>
    </header>
</template>
