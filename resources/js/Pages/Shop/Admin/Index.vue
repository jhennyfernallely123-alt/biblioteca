<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import { formatCop } from '@/formatCop';
import ShopIcon from '@/Components/Shop/ShopIcon.vue';

defineProps({
    stats: { type: Object, required: true },
    recentProducts: { type: Array, default: () => [] },
    pendingOrders: { type: Array, default: () => [] },
});
const { t } = useI18n();

const statCards = computed(() => [
    { key: 'products', label: t('ui.shop_admin_products'), href: '/shop/admin/products', icon: 'package', tone: 'bg-accent-soft text-accent' },
    { key: 'categories', label: t('ui.shop_admin_categories'), href: '/shop/admin/categories', icon: 'grid', tone: 'bg-tertiary/10 text-tertiary' },
    { key: 'combos', label: t('ui.shop_admin_combos'), href: '/shop/admin/combos', icon: 'gift', tone: 'bg-dorado/15 text-dorado' },
    { key: 'pending_orders', label: t('ui.shop_pending_short'), href: '/shop/admin/orders', icon: 'bag', tone: 'bg-salvia/20 text-salvia' },
]);

const manageCards = computed(() => [
    { label: 'ui.shop_admin_products', desc: 'ui.shop_admin_products_desc', href: '/shop/admin/products', icon: 'package', tone: 'bg-accent-soft/70', iconTone: 'text-accent' },
    { label: 'ui.shop_admin_categories', desc: 'ui.shop_admin_categories_desc', href: '/shop/admin/categories', icon: 'grid', tone: 'bg-tertiary/10', iconTone: 'text-tertiary' },
    { label: 'ui.shop_admin_combos', desc: 'ui.shop_admin_combos_desc', href: '/shop/admin/combos', icon: 'gift', tone: 'bg-dorado/15', iconTone: 'text-dorado' },
    { label: 'ui.shop_admin_orders', desc: 'ui.shop_admin_orders_desc', href: '/shop/admin/orders', icon: 'bag', tone: 'bg-salvia/15', iconTone: 'text-salvia' },
]);
</script>

<template>
    <Head :title="t('ui.shop_admin_title')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-6xl space-y-6 pb-6">
            <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.28em] text-dorado">{{ t('ui.shop_admin_kicker') }}</p>
                    <h1 class="mt-1 font-serif text-3xl text-heading sm:text-4xl">{{ t('ui.shop_admin_title') }}</h1>
                    <p class="mt-1 text-sm text-ink-muted">{{ t('ui.shop_admin_subtitle') }}</p>
                </div>
                <Link href="/shop"
                    class="inline-flex items-center gap-2 self-start rounded-pill border border-edge bg-surface px-4 py-2.5 text-sm font-medium text-ink transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none sm:self-auto">
                    <ShopIcon name="store" :size="16" />
                    {{ t('ui.shop_view_store') }}
                </Link>
            </header>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                <Link v-for="card in statCards" :key="card.key" :href="card.href"
                    class="group rounded-boutique border border-edge/60 bg-surface p-4 shadow-boutique-soft transition duration-300 hover:-translate-y-1 hover:border-dorado/40 hover:shadow-boutique motion-reduce:transform-none motion-reduce:transition-none">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl" :class="card.tone">
                        <ShopIcon :name="card.icon" :size="20" />
                    </span>
                    <p class="mt-3 font-serif text-3xl text-heading">{{ stats[card.key] }}</p>
                    <p class="text-xs text-ink-muted">{{ card.label }}</p>
                </Link>
            </div>

            <section class="rounded-boutique border border-edge/60 bg-surface/60 p-4 shadow-boutique-soft sm:p-5">
                <h2 class="font-serif text-xl text-heading">{{ t('ui.shop_manage_store') }}</h2>
                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    <Link v-for="card in manageCards" :key="card.href" :href="card.href"
                        class="group flex items-start justify-between gap-3 rounded-boutique border border-edge/50 p-4 transition duration-200 hover:-translate-y-0.5 hover:border-dorado/40 hover:shadow-boutique motion-reduce:transform-none motion-reduce:transition-none"
                        :class="card.tone">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface/70" :class="card.iconTone">
                                <ShopIcon :name="card.icon" :size="20" />
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-ink">{{ t(card.label) }}</h3>
                                <p class="mt-0.5 text-xs text-ink-muted">{{ t(card.desc) }}</p>
                            </div>
                        </div>
                        <ShopIcon name="arrow" :size="16"
                            class="mt-1 shrink-0 text-ink-soft transition duration-200 group-hover:translate-x-0.5 group-hover:text-accent motion-reduce:transform-none motion-reduce:transition-none" />
                    </Link>
                </div>
            </section>

            <section class="space-y-3">
                <h2 class="font-serif text-xl text-heading">{{ t('ui.shop_quick_actions') }}</h2>
                <div class="flex flex-wrap gap-2">
                    <Link href="/shop/admin/products/create"
                        class="inline-flex items-center gap-2 rounded-pill bg-accent px-4 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong motion-reduce:transition-none">
                        <ShopIcon name="plus" :size="16" />
                        {{ t('ui.shop_new_product') }}
                    </Link>
                    <Link href="/shop/admin/categories"
                        class="inline-flex items-center gap-2 rounded-pill border border-edge bg-surface px-4 py-2.5 text-sm font-medium text-ink transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none">
                        <ShopIcon name="grid" :size="16" />
                        {{ t('ui.shop_new_category') }}
                    </Link>
                    <Link href="/shop/admin/combos/create"
                        class="inline-flex items-center gap-2 rounded-pill border border-edge bg-surface px-4 py-2.5 text-sm font-medium text-ink transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none">
                        <ShopIcon name="gift" :size="16" />
                        {{ t('ui.shop_new_combo') }}
                    </Link>
                </div>
            </section>

            <section class="rounded-boutique border border-edge/60 bg-surface p-4 shadow-boutique-soft sm:p-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-serif text-xl text-heading">{{ t('ui.shop_my_products') }}</h2>
                    <Link href="/shop/admin/products"
                        class="inline-flex items-center gap-1 text-xs font-medium text-accent underline-offset-4 hover:underline">
                        {{ t('ui.shop_view_all_products') }}
                        <ShopIcon name="arrow" :size="13" />
                    </Link>
                </div>

                <div v-if="recentProducts.length" class="mt-3 divide-y divide-edge/60">
                    <article v-for="product in recentProducts" :key="product.id" class="flex flex-wrap items-center gap-3 py-3">
                        <img v-if="product.image_url" :src="product.image_url" :alt="product.name"
                            class="h-14 w-14 rounded-control object-cover">
                        <div v-else class="flex h-14 w-14 items-center justify-center rounded-control bg-surface-sunken text-ink-soft">
                            <ShopIcon name="package" :size="20" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-ink">{{ product.name }}</p>
                            <p class="text-xs text-ink-muted">{{ product.category }}</p>
                            <p class="text-[11px] text-ink-soft">{{ t('ui.shop_units_available', { count: product.stock }) }}</p>
                        </div>
                        <p class="text-sm font-semibold text-accent">{{ formatCop(product.price_cop) }}</p>
                        <Link :href="`/shop/admin/products/${product.id}/edit`" :aria-label="t('ui.shop_edit')"
                            class="flex h-9 w-9 items-center justify-center rounded-full border border-edge text-ink-muted transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none">
                            <ShopIcon name="edit" :size="15" />
                        </Link>
                    </article>
                </div>

                <div v-else class="mt-3 rounded-boutique border border-dashed border-edge px-4 py-8 text-center">
                    <ShopIcon name="package" :size="26" class="mx-auto text-dorado" />
                    <p class="mt-2 text-sm text-ink-muted">{{ t('ui.shop_products_empty') }}</p>
                </div>
            </section>

            <section class="rounded-boutique border border-edge/60 bg-surface p-4 shadow-boutique-soft sm:p-5">
                <h2 class="font-serif text-xl text-heading">{{ t('ui.shop_pending_orders') }}</h2>

                <div v-if="pendingOrders.length" class="mt-3 space-y-2">
                    <Link v-for="order in pendingOrders" :key="order.id" :href="`/shop/admin/orders/${order.id}`"
                        class="flex flex-wrap items-center justify-between gap-3 rounded-card border border-edge/60 bg-surface-raised/60 p-3 transition duration-200 hover:border-accent motion-reduce:transition-none">
                        <div>
                            <p class="text-sm font-semibold text-ink">{{ t('ui.shop_order_number', { id: order.id }) }}</p>
                            <p class="text-xs text-ink-muted">{{ order.customer }} · {{ order.created_at }}</p>
                        </div>
                        <p class="text-sm font-semibold text-accent">{{ formatCop(order.total_cop) }}</p>
                    </Link>
                </div>

                <div v-else class="mt-3 flex flex-col items-center justify-center rounded-boutique border border-dashed border-edge px-4 py-10 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-salvia/20 text-salvia">
                        <ShopIcon name="bag" :size="22" />
                    </span>
                    <p class="mt-3 text-sm font-medium text-ink">{{ t('ui.shop_no_pending_orders') }}</p>
                    <p class="mt-1 text-xs text-ink-muted">{{ t('ui.shop_no_pending_orders_hint') }}</p>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
