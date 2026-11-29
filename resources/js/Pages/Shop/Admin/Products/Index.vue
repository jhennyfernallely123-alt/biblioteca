<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { formatCop } from '@/formatCop';
import BackLink from '@/Components/Shop/BackLink.vue';

defineProps({ products: { type: Array, required: true } });
const { t } = useI18n();

function deactivate(product) {
    router.delete(`/shop/admin/products/${product.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head :title="t('ui.shop_admin_products')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-6xl space-y-6">
            <BackLink href="/shop/admin" :label="t('ui.shop_back_panel')" />
            <div class="flex items-center justify-between">
                <h1 class="font-serif text-3xl text-heading">{{ t('ui.shop_admin_products') }}</h1>
                <Link href="/shop/admin/products/create" class="rounded-control bg-accent px-4 py-2 text-sm text-on-accent">{{ t('ui.shop_create') }}</Link>
            </div>
            <div class="space-y-2">
                <article v-for="product in products" :key="product.id" class="flex flex-wrap items-center justify-between gap-3 rounded-card border border-edge bg-surface p-4">
                    <div>
                        <h2 class="font-serif text-lg text-heading">{{ product.name }}</h2>
                        <p class="text-xs text-ink-muted">{{ product.category?.name }} · {{ formatCop(product.price_cop) }} · {{ product.stock }}</p>
                    </div>
                    <div class="flex gap-2">
                        <Link :href="`/shop/admin/products/${product.id}/edit`" class="rounded-control border border-edge px-3 py-2 text-sm text-ink">{{ t('ui.shop_edit') }}</Link>
                        <button type="button" class="rounded-control border border-edge px-3 py-2 text-sm text-ink-muted" @click="deactivate(product)">{{ t('ui.shop_delete') }}</button>
                    </div>
                </article>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
