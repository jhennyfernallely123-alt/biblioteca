<script setup>
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useI18n } from '@/i18n';
import ShopBanner from '@/Components/Shop/ShopBanner.vue';
import ProductCard from '@/Components/Shop/ProductCard.vue';
import ComboCard from '@/Components/Shop/ComboCard.vue';
import ShopCategoryIcon from '@/Components/Shop/ShopCategoryIcon.vue';
import ShopIcon from '@/Components/Shop/ShopIcon.vue';

const props = defineProps({
    title: String, subtitle: String, categories: Array, featured: Array,
    products: Array, combos: Array, filters: Object, cartCount: Number,
});
const { t } = useI18n();
const search = ref(props.filters.q ?? '');
const isMaster = computed(() => usePage().props.auth?.user?.is_master ?? false);

function applyFilters() {
    router.get('/shop', { q: search.value || undefined, category: props.filters.category || undefined }, { preserveState: true });
}

function setCategory(id) {
    router.get('/shop', { q: search.value || undefined, category: id || undefined }, { preserveState: true });
}
</script>

<template>
    <Head :title="title" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-[1200px] space-y-8 pb-8">
            <ShopBanner :title="title" :subtitle="subtitle" />

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <ShopIcon name="search" :size="18"
                        class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-soft" />
                    <input v-model="search" type="search" :placeholder="t('ui.shop_search_placeholder')"
                        class="w-full rounded-pill border border-edge bg-surface py-3 pl-11 pr-4 text-sm text-ink shadow-soft transition duration-200 placeholder:text-ink-soft focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25 motion-reduce:transition-none"
                        @keyup.enter="applyFilters">
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="/shop/cart"
                        class="inline-flex items-center gap-2 rounded-pill bg-accent px-4 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-300 hover:bg-accent-strong hover:shadow-boutique motion-reduce:transition-none">
                        <ShopIcon name="bag" :size="17" />
                        {{ t('ui.shop_cart') }}
                        <span class="rounded-pill bg-scrim/10 px-2 py-0.5 text-xs font-semibold">{{ cartCount }}</span>
                    </a>
                    <a v-if="isMaster" href="/shop/admin"
                        class="inline-flex items-center gap-2 rounded-pill border border-edge bg-surface px-4 py-2.5 text-sm font-medium text-ink transition duration-300 hover:border-accent hover:text-accent motion-reduce:transition-none">
                        <ShopIcon name="shield" :size="16" />
                        {{ t('ui.shop_admin') }}
                    </a>
                </div>
            </div>

            <section class="space-y-4">
                <div class="flex items-end justify-between gap-3">
                    <h2 class="font-serif text-xl text-heading sm:text-2xl">{{ t('ui.shop_categories_title') }}</h2>
                    <button v-if="filters.category" type="button"
                        class="text-xs font-medium text-accent underline-offset-4 hover:underline"
                        @click="setCategory(null)">{{ t('ui.shop_view_all') }}</button>
                </div>

                <div class="grid grid-cols-3 gap-x-3 gap-y-5 sm:grid-cols-6 lg:grid-cols-8">
                    <button type="button" class="group flex flex-col items-center gap-2" @click="setCategory(null)">
                        <span class="flex h-16 w-16 items-center justify-center rounded-full border transition duration-300 sm:h-20 sm:w-20"
                            :class="!filters.category
                                ? 'border-accent bg-accent-soft text-accent shadow-glow-accent'
                                : 'border-edge bg-surface text-ink-muted group-hover:-translate-y-0.5 group-hover:border-accent group-hover:text-accent'">
                            <ShopIcon name="grid" :size="24" />
                        </span>
                        <span class="min-h-[2.25rem] text-center text-[11px] leading-tight"
                            :class="!filters.category ? 'font-semibold text-accent' : 'text-ink-muted'">
                            {{ t('ui.shop_all_categories') }}
                        </span>
                    </button>

                    <button v-for="category in categories" :key="category.id" type="button"
                        class="group flex flex-col items-center gap-2" @click="setCategory(category.id)">
                        <span class="flex h-16 w-16 items-center justify-center rounded-full border transition duration-300 sm:h-20 sm:w-20"
                            :class="filters.category === category.id
                                ? 'border-accent bg-accent-soft text-accent shadow-glow-accent'
                                : 'border-edge bg-surface text-ink-muted group-hover:-translate-y-0.5 group-hover:border-accent group-hover:text-accent'">
                            <ShopCategoryIcon :slug="category.slug" :size="24" />
                        </span>
                        <span class="min-h-[2.25rem] text-center text-[11px] leading-tight"
                            :class="filters.category === category.id ? 'font-semibold text-accent' : 'text-ink-muted'">
                            {{ category.name }}
                        </span>
                    </button>
                </div>
            </section>

            <section v-if="featured.length" class="space-y-4">
                <div class="flex items-center gap-3">
                    <h2 class="inline-flex items-center gap-2 font-serif text-xl text-heading sm:text-2xl">
                        <ShopIcon name="sparkle" :size="18" class="text-dorado" />
                        {{ t('ui.shop_featured') }}
                    </h2>
                    <span class="h-px flex-1 bg-gradient-to-r from-dorado/50 to-transparent"></span>
                </div>
                <div class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 sm:gap-6 lg:grid-cols-3 xl:grid-cols-4">
                    <ProductCard v-for="product in featured" :key="product.id" :product="product" />
                </div>
            </section>

            <section v-if="combos.length" class="space-y-4">
                <div class="flex items-center gap-3">
                    <h2 class="inline-flex items-center gap-2 font-serif text-xl text-heading sm:text-2xl">
                        <ShopIcon name="sparkle" :size="18" class="text-dorado" />
                        {{ t('ui.shop_combos') }}
                    </h2>
                    <span class="h-px flex-1 bg-gradient-to-r from-dorado/50 to-transparent"></span>
                </div>
                <div class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 sm:gap-6 lg:grid-cols-3 xl:grid-cols-4">
                    <ComboCard v-for="combo in combos" :key="combo.id" :combo="combo" />
                </div>
            </section>

            <section id="productos" class="space-y-4 scroll-mt-6">
                <div class="flex items-center gap-3">
                    <h2 class="inline-flex items-center gap-2 font-serif text-xl text-heading sm:text-2xl">
                        <ShopIcon name="sparkle" :size="18" class="text-dorado" />
                        {{ t('ui.shop_treasures') }}
                    </h2>
                    <span class="h-px flex-1 bg-gradient-to-r from-dorado/50 to-transparent"></span>
                </div>
                <div v-if="products.length"
                    class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 sm:gap-6 lg:grid-cols-3 xl:grid-cols-4">
                    <ProductCard v-for="product in products" :key="product.id" :product="product" />
                </div>
                <div v-else
                    class="rounded-boutique border border-dashed border-edge bg-surface/60 px-6 py-12 text-center">
                    <ShopIcon name="sparkle" :size="28" class="mx-auto text-dorado" />
                    <p class="mt-3 text-sm text-ink-muted">{{ t('ui.shop_no_results') }}</p>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
