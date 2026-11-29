<script setup>
import { useI18n } from '@/i18n';
import { formatCop } from '@/formatCop';

defineProps({ totals: { type: Object, required: true } });
const { t } = useI18n();
</script>

<template>
    <div class="rounded-card border border-edge bg-surface-raised p-4">
        <p class="text-sm text-ink-muted">{{ t('ui.shop_subtotal') }}: {{ formatCop(totals.subtotal_cop) }}</p>
        <p class="mt-1 text-base font-semibold text-ink">{{ t('ui.shop_total') }}: {{ formatCop(totals.total_cop) }}</p>
    </div>
</template>
