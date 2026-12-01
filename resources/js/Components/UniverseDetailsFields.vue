<script setup>
import { useI18n } from '@/i18n';
import NavIcon from '@/Components/NavIcon.vue';
import UniverseTypePicker from '@/Components/UniverseTypePicker.vue';

defineProps({
    types: { type: Array, required: true },
    errors: { type: Object, default: () => ({}) },
    heading: { type: String, required: true },
    subheading: { type: String, required: true },
});

const name = defineModel('name', { type: String, default: '' });
const type = defineModel('type', { type: String, default: 'series' });

const { t } = useI18n();
</script>

<template>
    <div class="space-y-6">
        <div class="flex items-start gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent ring-1 ring-dorado/30">
                <NavIcon name="decorations" :size="21" />
            </span>
            <div>
                <h2 class="font-serif text-xl text-heading">{{ heading }}</h2>
                <p class="text-xs text-ink-muted">{{ subheading }}</p>
            </div>
        </div>

        <div>
            <label for="universe-name" class="mb-1.5 block text-xs font-medium text-ink-muted">
                {{ t('ui.universe_name_label') }}
                <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <input id="universe-name" v-model="name" type="text"
                class="w-full rounded-xl border bg-surface-raised px-3.5 py-2.5 text-sm text-ink shadow-soft transition duration-200 placeholder:text-ink-soft focus:outline-none focus:ring-2 focus:ring-accent/20 motion-reduce:transition-none"
                :class="errors.name ? 'border-danger' : 'border-edge focus:border-accent'"
                :placeholder="t('ui.universe_name_create_placeholder')" aria-required="true">
            <p class="mt-1.5 text-xs text-ink-soft">{{ t('ui.universe_name_help') }}</p>
            <p v-if="errors.name" class="mt-1 text-xs text-danger">{{ errors.name }}</p>
        </div>

        <div>
            <p class="text-xs font-medium text-ink-muted">{{ t('ui.universe_type') }}</p>
            <p class="mt-0.5 text-xs text-ink-soft">{{ t('ui.universe_type_help') }}</p>
            <UniverseTypePicker v-model="type" :types="types" :error="errors.type" />
        </div>
    </div>
</template>
