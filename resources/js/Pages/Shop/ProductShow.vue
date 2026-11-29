<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { formatCop } from '@/formatCop';
import QuantitySelector from '@/Components/Shop/QuantitySelector.vue';

const props = defineProps({ product: { type: Object, required: true } });
const { t } = useI18n();
const quantity = ref(1);

function add() {
    if (props.product.availability < 1) return;
    router.post('/shop/cart', {
        buyable_type: 'product',
        buyable_id: props.product.id,
        quantity: quantity.value,
    }, { preserveScroll: true });
}
</script>

<template>
    <Head :title="product.name" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-5xl space-y-6">
            <div class="grid gap-6 sm:grid-cols-2">
                <div class="grid grid-cols-2 gap-2">
                    <img v-for="image in product.images" :key="image.id" :src="image.url" :alt="product.name" class="aspect-square w-full rounded-card object-cover">
                </div>
                <div class="space-y-3">
                    <p class="text-sm uppercase tracking-widest text-dorado">{{ product.category }}</p>
                    <h1 class="font-serif text-3xl text-heading">{{ product.name }}</h1>
                    <p class="text-lg font-semibold text-accent">{{ formatCop(product.price_cop) }}</p>
                    <p class="text-sm text-ink-muted">
                        {{ product.availability > 0 ? t('ui.shop_available', { count: product.availability }) : t('ui.shop_out_of_stock') }}
                    </p>
                    <p class="text-sm text-ink">{{ product.description }}</p>
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <QuantitySelector v-model="quantity" :max="Math.max(1, product.availability)" />
                        <button type="button" class="rounded-control bg-accent px-4 py-2 text-sm text-on-accent hover:bg-accent-strong"
                            :disabled="product.availability < 1" @click="add">
                            {{ t('ui.shop_add_to_cart') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
