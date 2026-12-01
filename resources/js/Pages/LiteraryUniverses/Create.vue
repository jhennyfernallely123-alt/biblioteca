<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import NavIcon from '@/Components/NavIcon.vue';
import UniverseDetailsFields from '@/Components/UniverseDetailsFields.vue';
import UniversePageHeader from '@/Components/UniversePageHeader.vue';
import { useI18n } from '@/i18n';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    types: { type: Array, required: true },
});

const { t } = useI18n();

const form = useForm({
    name: '',
    type: 'series',
});

watch(() => form.type, () => {
    if (!props.types.some((type) => type.key === form.type)) {
        form.type = props.types[0]?.key ?? 'series';
    }
});

function create(withBooks) {
    form.transform((data) => ({ ...data, add: withBooks ? 1 : undefined }));
    form.post(route('literary-universes.store'));
}
</script>

<template>
    <Head :title="t('ui.universe_create')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-4xl space-y-5">
            <UniversePageHeader :title="t('ui.universe_create')" :subtitle="t('ui.universe_create_subtitle')"
                back-href="/universes" />

            <form class="space-y-6 rounded-boutique border border-edge/60 bg-surface p-5 shadow-boutique-soft sm:p-6"
                @submit.prevent="create(false)">
                <UniverseDetailsFields v-model:name="form.name" v-model:type="form.type" :types="types"
                    :errors="form.errors" :heading="t('ui.universe_create_inner_title')"
                    :subheading="t('ui.universe_create_inner_subtitle')" />

                <div class="flex items-start gap-3 rounded-boutique border border-dorado/25 bg-gradient-to-br from-dorado/10 via-surface to-surface-raised p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface/70 text-dorado">
                        <NavIcon name="reading" :size="20" />
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-ink">{{ t('ui.universe_connect_title') }}</p>
                        <p class="mt-0.5 text-xs text-ink-muted">{{ t('ui.universe_connect_help') }}</p>
                    </div>
                </div>

                <div class="flex flex-col gap-3 border-t border-edge/60 pt-4 sm:flex-row sm:items-center sm:justify-between">
                    <Link href="/universes"
                        class="inline-flex items-center justify-center rounded-pill border border-edge bg-surface px-4 py-2.5 text-sm text-ink transition duration-200 hover:bg-surface-raised motion-reduce:transition-none">
                        {{ t('ui.cancel') }}
                    </Link>

                    <div class="flex flex-col gap-2 sm:flex-row">
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-pill border border-dorado/60 bg-surface px-4 py-2.5 text-sm font-medium text-ink transition duration-200 hover:border-accent hover:text-accent disabled:cursor-not-allowed disabled:opacity-60 motion-reduce:transition-none"
                            :disabled="form.processing">
                            {{ t('ui.universe_save') }}
                        </button>

                        <button type="button"
                            class="inline-flex items-center justify-center gap-2 rounded-pill bg-accent px-4 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong hover:shadow-boutique disabled:cursor-not-allowed disabled:opacity-60 motion-reduce:transition-none"
                            :disabled="form.processing" @click="create(true)">
                            {{ t('ui.universe_create_and_add') }}
                            <NavIcon name="arrow" :size="15" />
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
