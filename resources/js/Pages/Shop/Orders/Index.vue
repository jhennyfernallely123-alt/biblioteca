<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { formatCop } from '@/formatCop';

defineProps({ orders: { type: Array, required: true } });
const { t } = useI18n();
</script>

<template>
    <Head :title="t('ui.shop_orders')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-5xl space-y-6">
            <h1 class="font-serif text-3xl text-heading">{{ t('ui.shop_orders') }}</h1>
            <p v-if="!orders.length" class="rounded-card border border-edge bg-surface p-6 text-sm text-ink-muted">{{ t('ui.shop_no_results') }}</p>
            <div v-else class="space-y-3">
                <Link v-for="order in orders" :key="order.id" :href="`/shop/orders/${order.id}`"
                    class="flex flex-wrap items-center justify-between gap-3 rounded-card border border-edge bg-surface p-4 hover:border-accent">
                    <span class="font-serif text-lg text-heading">{{ t('ui.shop_order_number', { id: order.id }) }}</span>
                    <span class="text-sm text-ink-muted">{{ order.created_at }}</span>
                    <span class="text-sm text-ink">{{ order.items_count }}</span>
                    <span class="text-sm text-ink">{{ order.status }}</span>
                    <span class="font-semibold text-accent">{{ formatCop(order.total_cop) }}</span>
                </Link>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
