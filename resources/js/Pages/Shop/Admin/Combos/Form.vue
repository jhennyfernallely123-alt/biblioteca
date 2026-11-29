<script setup>
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FloatingInput from '@/Components/FloatingInput.vue';
import { useI18n } from '@/i18n';
import BackLink from '@/Components/Shop/BackLink.vue';

const props = defineProps({ combo: { type: Object, default: null }, products: { type: Array, required: true } });
const { t } = useI18n();

const form = reactive({
    name: props.combo?.name ?? '',
    slug: props.combo?.slug ?? '',
    description: props.combo?.description ?? '',
    price_cop: props.combo?.price_cop ?? 0,
    is_active: props.combo?.is_active ?? true,
    image: null,
    items: props.combo?.items?.map((item) => ({ product_id: item.product_id, quantity: item.quantity })) ?? [],
});

function save() {
    const options = { forceFormData: true, preserveScroll: true };
    if (props.combo) {
        router.post(`/shop/admin/combos/${props.combo.id}`, { ...form, _method: 'patch' }, options);
    } else {
        router.post('/shop/admin/combos', form, options);
    }
}
</script>

<template>
    <Head :title="t('ui.shop_admin_combos')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-4xl space-y-6">
            <BackLink href="/shop/admin/combos" :label="t('ui.shop_back_combos')" />
            <h1 class="font-serif text-3xl text-heading">{{ combo ? t('ui.shop_edit') : t('ui.shop_create') }}</h1>

            <form class="grid gap-4 rounded-card border border-edge bg-surface p-4 sm:grid-cols-2" @submit.prevent="save">
                <FloatingInput v-model="form.name" :label="t('ui.shop_name')" required />
                <FloatingInput v-model="form.slug" :label="t('ui.shop_slug')" />
                <FloatingInput v-model="form.description" :label="t('ui.shop_description')" as="textarea" />
                <FloatingInput v-model="form.price_cop" :label="t('ui.shop_price_cop')" type="number" :min="0" />
                <label class="flex items-center gap-2 text-sm text-ink">
                    <input v-model="form.is_active" type="checkbox">{{ t('ui.shop_active') }}
                </label>
                <label class="text-sm text-ink">
                    {{ t('ui.shop_image') }}
                    <input type="file" accept="image/*" class="mt-1 block w-full text-sm" @change="form.image = $event.target.files[0]">
                </label>
                <div class="sm:col-span-2 space-y-3">
                    <div v-for="(item, index) in form.items" :key="index" class="flex flex-wrap items-end gap-2">
                        <FloatingInput v-model="item.product_id" :label="t('ui.shop_products')" as="select" class="min-w-40 flex-1">
                            <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }}</option>
                        </FloatingInput>
                        <FloatingInput v-model="item.quantity" :label="t('ui.shop_quantity')" type="number" :min="1" class="w-24" />
                        <button type="button" class="rounded-control border border-edge px-3 py-2 text-sm text-ink-muted" @click="form.items.splice(index, 1)">{{ t('ui.shop_remove') }}</button>
                    </div>
                    <button type="button" class="rounded-control border border-edge px-3 py-2 text-sm text-ink" @click="form.items.push({ product_id: products[0]?.id ?? '', quantity: 1 })">
                        {{ t('ui.shop_create') }}
                    </button>
                </div>
                <button type="submit" class="h-10 rounded-control bg-accent px-4 text-sm text-on-accent">{{ t('ui.shop_save') }}</button>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
