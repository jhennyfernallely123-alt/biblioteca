<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { formatCop } from '@/formatCop';
import QuantitySelector from '@/Components/Shop/QuantitySelector.vue';

const props = defineProps({ combo: { type: Object, required: true } });
const { t } = useI18n();
const quantity = ref(1);

function add() {
    if (props.combo.availability < 1) return;
    router.post('/shop/cart', {
        buyable_type: 'combo',
        buyable_id: props.combo.id,
        quantity: quantity.value,
    }, { preserveScroll: true });
}
</script>

<template>
    <Head :title="combo.name" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-5xl space-y-6">
            <div class="grid gap-6 sm:grid-cols-2">
                <img v-if="combo.image_url" :src="combo.image_url" :alt="combo.name" class="aspect-square w-full rounded-card object-cover">
                <div class="space-y-3">
                    <h1 class="font-serif text-3xl text-heading">{{ combo.name }}</h1>
                    <p class="text-sm text-ink-muted">{{ combo.description }}</p>
                    <p class="text-lg font-semibold text-accent">{{ formatCop(combo.price_cop) }}</p>
                    <p class="text-sm text-ink-muted">
                        {{ combo.availability > 0 ? t('ui.shop_available', { count: combo.availability }) : t('ui.shop_out_of_stock') }}
                    </p>
                    <ul class="list-inside list-disc text-sm text-ink">
                        <li v-for="(item, index) in combo.items" :key="index">{{ item.quantity }} × {{ item.name }}</li>
                    </ul>
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <QuantitySelector v-model="quantity" :max="Math.max(1, combo.availability)" />
                        <button type="button" class="rounded-control bg-accent px-4 py-2 text-sm text-on-accent hover:bg-accent-strong"
                            :disabled="combo.availability < 1" @click="add">
                            {{ t('ui.shop_add_to_cart') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
