<script setup>
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FloatingInput from '@/Components/FloatingInput.vue';
import { useI18n } from '@/i18n';
import BackLink from '@/Components/Shop/BackLink.vue';

const props = defineProps({ product: { type: Object, default: null }, categories: { type: Array, required: true } });
const { t } = useI18n();

const form = reactive({
    category_id: props.product?.category_id ?? props.categories[0]?.id ?? '',
    name: props.product?.name ?? '',
    slug: props.product?.slug ?? '',
    description: props.product?.description ?? '',
    price_cop: props.product?.price_cop ?? 0,
    stock: props.product?.stock ?? 0,
    is_active: props.product?.is_active ?? true,
    is_featured: props.product?.is_featured ?? false,
    images: [],
});

function save() {
    const options = { forceFormData: true, preserveScroll: true };
    if (props.product) {
        router.post(`/shop/admin/products/${props.product.id}`, { ...form, _method: 'patch' }, options);
    } else {
        router.post('/shop/admin/products', form, options);
    }
}

function removeImage(image) {
    router.delete(`/shop/admin/products/${props.product.id}/images/${image.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head :title="t('ui.shop_admin_products')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-4xl space-y-6">
            <BackLink href="/shop/admin/products" :label="t('ui.shop_back_products')" />
            <h1 class="font-serif text-3xl text-heading">{{ product ? t('ui.shop_edit') : t('ui.shop_create') }}</h1>

            <form class="grid gap-4 rounded-card border border-edge bg-surface p-4 sm:grid-cols-2" @submit.prevent="save">
                <FloatingInput v-model="form.name" :label="t('ui.shop_name')" required />
                <FloatingInput v-model="form.slug" :label="t('ui.shop_slug')" />
                <FloatingInput v-model="form.description" :label="t('ui.shop_description')" as="textarea" />
                <FloatingInput v-model="form.price_cop" :label="t('ui.shop_price_cop')" type="number" :min="0" />
                <FloatingInput v-model="form.stock" :label="t('ui.shop_stock')" type="number" :min="0" />
                <FloatingInput v-model="form.category_id" :label="t('ui.shop_category')" as="select">
                    <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                </FloatingInput>
                <label class="flex items-center gap-2 text-sm text-ink">
                    <input v-model="form.is_active" type="checkbox">{{ t('ui.shop_active') }}
                </label>
                <label class="flex items-center gap-2 text-sm text-ink">
                    <input v-model="form.is_featured" type="checkbox">{{ t('ui.shop_featured') }}
                </label>
                <label class="text-sm text-ink">
                    {{ t('ui.shop_image') }}
                    <input type="file" multiple accept="image/*" class="mt-1 block w-full text-sm"
                        @change="form.images = Array.from($event.target.files)">
                </label>
                <button type="submit" class="h-10 rounded-control bg-accent px-4 text-sm text-on-accent">{{ t('ui.shop_save') }}</button>
            </form>

            <div v-if="product?.images?.length" class="grid grid-cols-4 gap-3 sm:grid-cols-6">
                <div v-for="image in product.images" :key="image.id" class="space-y-1">
                    <img :src="`/shop/images/products/${image.id}`" :alt="product.name" class="aspect-square w-full rounded-control object-cover">
                    <button type="button" class="text-xs text-ink-muted" @click="removeImage(image)">{{ t('ui.shop_remove') }}</button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
