<script setup>
import { Link } from '@inertiajs/vue3';
import ShopIcon from './ShopIcon.vue';

defineProps({
    href: { type: String, required: true },
    label: { type: String, required: true },
});
</script>

<template>
    <Link :href="href"
        class="inline-flex items-center gap-2 rounded-pill border border-edge bg-surface px-3.5 py-2 text-sm font-medium text-ink transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none">
        <ShopIcon name="back" :size="16" />
        {{ label }}
    </Link>
</template>
