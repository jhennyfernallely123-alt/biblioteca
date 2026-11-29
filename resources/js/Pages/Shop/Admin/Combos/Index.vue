<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { formatCop } from '@/formatCop';
import BackLink from '@/Components/Shop/BackLink.vue';

defineProps({ combos: { type: Array, required: true } });
const { t } = useI18n();

function deactivate(combo) {
    router.delete(`/shop/admin/combos/${combo.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head :title="t('ui.shop_admin_combos')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-6xl space-y-6">
            <BackLink href="/shop/admin" :label="t('ui.shop_back_panel')" />
            <div class="flex items-center justify-between">
                <h1 class="font-serif text-3xl text-heading">{{ t('ui.shop_admin_combos') }}</h1>
                <Link href="/shop/admin/combos/create" class="rounded-control bg-accent px-4 py-2 text-sm text-on-accent">{{ t('ui.shop_create') }}</Link>
            </div>
            <div class="space-y-2">
                <article v-for="combo in combos" :key="combo.id" class="flex flex-wrap items-center justify-between gap-3 rounded-card border border-edge bg-surface p-4">
                    <div>
                        <h2 class="font-serif text-lg text-heading">{{ combo.name }}</h2>
                        <p class="text-xs text-ink-muted">{{ formatCop(combo.price_cop) }}</p>
                    </div>
                    <div class="flex gap-2">
                        <Link :href="`/shop/admin/combos/${combo.id}/edit`" class="rounded-control border border-edge px-3 py-2 text-sm text-ink">{{ t('ui.shop_edit') }}</Link>
                        <button type="button" class="rounded-control border border-edge px-3 py-2 text-sm text-ink-muted" @click="deactivate(combo)">{{ t('ui.shop_delete') }}</button>
                    </div>
                </article>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
