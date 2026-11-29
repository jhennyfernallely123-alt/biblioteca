<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { formatCop } from '@/formatCop';
import QuantitySelector from '@/Components/Shop/QuantitySelector.vue';
import CartSummary from '@/Components/Shop/CartSummary.vue';
import FloatingInput from '@/Components/FloatingInput.vue';

const props = defineProps({ items: { type: Array, required: true }, totals: { type: Object, required: true } });
const { t } = useI18n();
const address = ref('');
const phone = ref('');

function updateQuantity(item, value) {
    router.patch(`/shop/cart/items/${item.id}`, { quantity: value }, { preserveScroll: true });
}

function remove(item) {
    router.delete(`/shop/cart/items/${item.id}`, { preserveScroll: true });
}

function checkout() {
    router.post('/shop/orders', { delivery_address: address.value, delivery_phone: phone.value });
}
</script>

<template>
    <Head :title="t('ui.shop_cart')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-5xl space-y-6">
            <h1 class="font-serif text-3xl text-heading">{{ t('ui.shop_cart') }}</h1>

            <p v-if="!items.length" class="rounded-card border border-edge bg-surface p-6 text-sm text-ink-muted">
                {{ t('ui.shop_empty_cart') }}
            </p>

            <div v-else class="space-y-4">
                <article v-for="item in items" :key="item.id" class="flex flex-wrap items-center gap-4 rounded-card border border-edge bg-surface p-4">
                    <img v-if="item.image_url" :src="item.image_url" :alt="item.name" class="h-16 w-16 rounded-control object-cover">
                    <div class="min-w-0 flex-1">
                        <h2 class="truncate font-serif text-lg text-heading">{{ item.name }}</h2>
                        <p class="text-sm text-ink-muted">{{ formatCop(item.unit_price_cop) }}</p>
                    </div>
                    <QuantitySelector :model-value="item.quantity" :max="Math.max(item.quantity, item.availability)"
                        @update:model-value="(value) => updateQuantity(item, value)" />
                    <p class="w-24 text-right text-sm font-semibold text-ink">{{ formatCop(item.subtotal_cop) }}</p>
                    <button type="button" class="rounded-control border border-edge px-3 py-2 text-sm text-ink-muted hover:border-danger"
                        @click="remove(item)">{{ t('ui.shop_remove') }}</button>
                </article>

                <CartSummary :totals="totals" />

                <form class="space-y-3" @submit.prevent="checkout">
                    <FloatingInput v-model="address" :label="t('ui.shop_delivery_address')" as="textarea" required />
                    <FloatingInput v-model="phone" :label="t('ui.shop_delivery_phone')" type="tel" required />
                    <p class="text-sm text-ink-muted">{{ t('ui.shop_payment_on_delivery') }}</p>
                    <button type="submit" class="rounded-control bg-accent px-4 py-2 text-sm text-on-accent hover:bg-accent-strong">
                        {{ t('ui.shop_checkout') }}
                    </button>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
