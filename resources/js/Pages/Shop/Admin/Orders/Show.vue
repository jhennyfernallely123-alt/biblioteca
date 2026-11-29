<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { formatCop } from '@/formatCop';
import BackLink from '@/Components/Shop/BackLink.vue';

const props = defineProps({ order: { type: Object, required: true } });
const { t } = useI18n();
const status = ref(props.order.status);

function updateStatus() {
    router.patch(`/shop/admin/orders/${props.order.id}`, { status: status.value }, { preserveScroll: true });
}
</script>

<template>
    <Head :title="t('ui.shop_order_number', { id: order.id })" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-5xl space-y-6">
            <BackLink href="/shop/admin/orders" :label="t('ui.shop_back_orders')" />
            <h1 class="font-serif text-3xl text-heading">{{ t('ui.shop_order_number', { id: order.id }) }}</h1>
            <div class="rounded-card border border-edge bg-surface p-4">
                <p class="text-sm text-ink">{{ t('ui.shop_customer') }}: {{ order.user?.name }}</p>
                <p class="text-sm text-ink-muted">{{ t('ui.shop_date') }}: {{ order.created_at }}</p>
                <p class="text-sm text-ink">{{ t('ui.shop_delivery_address') }}: {{ order.delivery_address }}</p>
                <p class="text-sm text-ink">{{ t('ui.shop_delivery_phone') }}: {{ order.delivery_phone }}</p>
                <p class="text-sm text-ink">{{ t('ui.shop_payment_on_delivery') }}</p>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <select v-model="status" class="rounded-control border border-edge bg-surface px-3 py-2 text-sm text-ink">
                        <option value="pendiente">pendiente</option>
                        <option value="confirmado">confirmado</option>
                        <option value="rechazado">rechazado</option>
                    </select>
                    <button type="button" class="rounded-control bg-accent px-4 py-2 text-sm text-on-accent" @click="updateStatus">{{ t('ui.shop_save') }}</button>
                </div>
            </div>
            <div class="space-y-2">
                <article v-for="(item, index) in order.items" :key="index" class="flex justify-between rounded-card border border-edge bg-surface p-4 text-sm text-ink">
                    <span>{{ item.quantity }} × {{ item.name_snapshot }}</span>
                    <span>{{ formatCop(item.subtotal_cop) }}</span>
                </article>
            </div>
            <p class="text-right text-lg font-semibold text-accent">{{ t('ui.shop_total') }}: {{ formatCop(order.total_cop) }}</p>
        </div>
    </AuthenticatedLayout>
</template>
