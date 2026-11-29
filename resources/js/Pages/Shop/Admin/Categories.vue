<script setup>
import { Head, router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FloatingInput from '@/Components/FloatingInput.vue';
import { useI18n } from '@/i18n';
import BackLink from '@/Components/Shop/BackLink.vue';

defineProps({ categories: { type: Array, required: true } });
const { t } = useI18n();
const editing = ref(null);
const form = reactive({ name: '', slug: '', description: '', is_active: true, sort_order: 0 });

function edit(category) {
    editing.value = category.id;
    Object.assign(form, {
        name: category.name,
        slug: category.slug,
        description: category.description ?? '',
        is_active: category.is_active,
        sort_order: category.sort_order,
    });
}

function reset() {
    editing.value = null;
    Object.assign(form, { name: '', slug: '', description: '', is_active: true, sort_order: 0 });
}

function save() {
    const payload = { ...form };
    if (editing.value) {
        router.patch(`/shop/admin/categories/${editing.value}`, payload, { preserveScroll: true, onSuccess: reset });
    } else {
        router.post('/shop/admin/categories', payload, { preserveScroll: true, onSuccess: reset });
    }
}

function deactivate(category) {
    router.delete(`/shop/admin/categories/${category.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head :title="t('ui.shop_admin_categories')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-5xl space-y-6">
            <BackLink href="/shop/admin" :label="t('ui.shop_back_panel')" />
            <h1 class="font-serif text-3xl text-heading">{{ t('ui.shop_admin_categories') }}</h1>

            <form class="grid gap-4 rounded-card border border-edge bg-surface p-4 sm:grid-cols-2" @submit.prevent="save">
                <FloatingInput v-model="form.name" :label="t('ui.shop_name')" required />
                <FloatingInput v-model="form.slug" :label="t('ui.shop_slug')" />
                <FloatingInput v-model="form.description" :label="t('ui.shop_description')" as="textarea" />
                <FloatingInput v-model="form.sort_order" :label="t('ui.shop_sort_order')" type="number" :min="0" />
                <label class="flex items-center gap-2 text-sm text-ink">
                    <input v-model="form.is_active" type="checkbox">{{ t('ui.shop_active') }}
                </label>
                <div class="flex gap-2">
                    <button type="submit" class="rounded-control bg-accent px-4 py-2 text-sm text-on-accent">
                        {{ editing ? t('ui.shop_save') : t('ui.shop_create') }}
                    </button>
                    <button v-if="editing" type="button" class="rounded-control border border-edge px-4 py-2 text-sm text-ink" @click="reset">
                        {{ t('ui.shop_back') }}
                    </button>
                </div>
            </form>

            <div class="space-y-2">
                <article v-for="category in categories" :key="category.id" class="flex flex-wrap items-center justify-between gap-3 rounded-card border border-edge bg-surface p-4">
                    <div>
                        <h2 class="font-serif text-lg text-heading">{{ category.name }}</h2>
                        <p class="text-xs text-ink-muted">{{ category.is_active ? t('ui.shop_active') : t('ui.shop_inactive') }}</p>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" class="rounded-control border border-edge px-3 py-2 text-sm text-ink" @click="edit(category)">{{ t('ui.shop_edit') }}</button>
                        <button type="button" class="rounded-control border border-edge px-3 py-2 text-sm text-ink-muted" @click="deactivate(category)">{{ t('ui.shop_delete') }}</button>
                    </div>
                </article>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
