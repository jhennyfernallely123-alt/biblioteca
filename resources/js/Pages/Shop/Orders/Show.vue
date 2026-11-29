<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { formatCop } from '@/formatCop';

defineProps({ order: { type: Object, required: true } });
const { t } = useI18n();
</script>

<template>
    <Head :title="t('ui.shop_order_number', { id: order.id })" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-5xl space-y-6">
            <h1 class="font-serif text-3xl text-heading">{{ t('ui.shop_order_number', { id: order.id }) }}</h1>
            <div class="rounded-card border border-edge bg-surface p-4">
                <p class="text-sm text-ink-muted">{{ t('ui.shop_order_status') }}: {{ order.status }}</p>
                <p class="text-sm text-ink-muted">{{ t('ui.shop_date') }}: {{ order.created_at }}</p>
                <p class="text-sm text-ink">{{ t('ui.shop_delivery_address') }}: {{ order.delivery_address }}</p>
                <p class="text-sm text-ink">{{ t('ui.shop_delivery_phone') }}: {{ order.delivery_phone }}</p>
                <p class="text-sm text-ink">{{ t('ui.shop_payment_on_delivery') }}</p>
            </div>
            <div class="space-y-2">
                <article v-for="(item, index) in order.items" :key="index" class="flex justify-between rounded-card border border-edge bg-surface p-4 text-sm text-ink">
                    <span>{{ item.quantity }} × {{ item.name }}</span>
                    <span>{{ formatCop(item.subtotal_cop) }}</span>
                </article>
            </div>
            <p class="text-right text-lg font-semibold text-accent">{{ t('ui.shop_total') }}: {{ formatCop(order.total_cop) }}</p>
        </div>
    </AuthenticatedLayout>
</template>
