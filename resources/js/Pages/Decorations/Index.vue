<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DecorationCatalog from '@/Components/DecorationCatalog.vue';
import { useI18n } from '@/i18n';

defineProps({
    decorations: { type: Array, default: () => [] },
    isMaster: { type: Boolean, default: false },
});

const { t } = useI18n();
</script>

<template>
    <Head :title="t('ui.decorations_heading')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-6xl space-y-5 pb-6">
            <header class="flex flex-col gap-4">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.28em] text-dorado">
                        {{ t('ui.decorations_kicker') }}
                    </p>
                    <h1 class="mt-1 font-serif text-3xl text-heading sm:text-4xl">
                        {{ t('ui.decorations_heading') }}
                    </h1>
                    <p class="mt-1 max-w-2xl text-sm text-ink-muted">
                        {{ t('ui.decorations_subtitle') }}
                    </p>
                </div>
            </header>

            <DecorationCatalog :decorations="decorations" :is-master="isMaster" />
        </div>
    </AuthenticatedLayout>
</template>
