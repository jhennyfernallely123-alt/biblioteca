<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useI18n } from '@/i18n';
import { formatCop } from '@/formatCop';
import ShopImageCarousel from './ShopImageCarousel.vue';
import ShopIcon from './ShopIcon.vue';

const props = defineProps({ product: { type: Object, required: true } });
const { t } = useI18n();
const liked = ref(false);

function add() {
    if (props.product.availability < 1) return;
    router.post('/shop/cart', {
        buyable_type: 'product',
        buyable_id: props.product.id,
        quantity: 1,
    }, { preserveScroll: true });
}
</script>

<template>
    <article
        class="group flex h-full flex-col overflow-hidden rounded-boutique border border-edge/60 bg-surface shadow-boutique-soft transition duration-300 ease-out hover:-translate-y-1 hover:shadow-boutique motion-reduce:transform-none motion-reduce:transition-none">
        <Link :href="`/shop/products/${product.id}`" data-product-detail
            class="block aspect-[4/3] overflow-hidden bg-surface-sunken" :aria-label="product.name">
            <ShopImageCarousel
                :images="product.image_urls ?? (product.image_url ? [product.image_url] : [])"
                :alt="product.name"
            />
        </Link>

        <div class="flex flex-1 flex-col gap-2 p-4">
            <p class="text-[11px] uppercase tracking-[0.14em] text-ink-soft">{{ product.category }}</p>
            <Link :href="`/shop/products/${product.id}`">
                <h3
                    class="line-clamp-2 text-[15px] font-semibold leading-snug text-ink transition duration-200 hover:text-accent motion-reduce:transition-none">
                    {{ product.name }}
                </h3>
            </Link>

            <div class="mt-auto space-y-2 pt-1">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-lg font-semibold text-accent">{{ formatCop(product.price_cop) }}</p>
                    <button type="button" :aria-label="t('ui.shop_favorite')" :aria-pressed="liked"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-accent/20 bg-accent-soft text-accent transition duration-200 hover:border-accent motion-reduce:transition-none"
                        @click="liked = !liked">
                        <ShopIcon name="heart" :size="17" :filled="liked" />
                    </button>
                </div>

                <p class="inline-flex items-center gap-1.5 text-xs"
                    :class="product.availability > 0 ? 'text-ink-muted' : 'text-danger'">
                    <span class="h-1.5 w-1.5 rounded-full"
                        :class="product.availability > 0 ? 'bg-success' : 'bg-danger'"></span>
                    {{ product.availability > 0 ? t('ui.shop_in_stock') : t('ui.shop_out_of_stock') }}
                </p>

                <button type="button" data-add-to-cart :aria-label="t('ui.shop_add_to_cart')"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-accent px-3 py-2.5 text-sm font-semibold text-on-accent transition duration-200 hover:bg-accent-strong disabled:cursor-not-allowed disabled:opacity-60 motion-reduce:transition-none"
                    :disabled="product.availability < 1" @click="add">
                    <ShopIcon name="bag" :size="16" />
                    {{ t('ui.shop_add_to_cart') }}
                </button>
            </div>
        </div>
    </article>
</template>
