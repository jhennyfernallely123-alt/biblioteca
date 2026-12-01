<script setup>
import { useI18n } from '@/i18n';
import NavIcon from '@/Components/NavIcon.vue';
import UniverseTypeArt from '@/Components/UniverseTypeArt.vue';

defineProps({
    types: { type: Array, required: true },
    error: { type: String, default: '' },
});

const type = defineModel({ type: String, default: 'series' });

const { t } = useI18n();

const TYPE_META = {
    bilogy: { desc: 'ui.universe_type_bilogy_desc', chip: 'bg-accent-soft text-accent', art: 'text-accent' },
    trilogy: { desc: 'ui.universe_type_trilogy_desc', chip: 'bg-tertiary/10 text-tertiary', art: 'text-tertiary' },
    tetralogy: { desc: 'ui.universe_type_tetralogy_desc', chip: 'bg-secondary/10 text-secondary', art: 'text-secondary' },
    saga: { desc: 'ui.universe_type_saga_desc', chip: 'bg-salvia/20 text-salvia', art: 'text-salvia' },
    series: { desc: 'ui.universe_type_series_desc', chip: 'bg-dorado/15 text-dorado', art: 'text-dorado' },
    other: { desc: 'ui.universe_type_other_desc', chip: 'bg-surface-sunken text-ink-muted', art: 'text-ink-muted' },
};

function metaFor(key) {
    return TYPE_META[key] ?? TYPE_META.other;
}
</script>

<template>
    <div>
        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <button v-for="option in types" :key="option.key" type="button"
                class="group relative flex h-full items-start gap-3 rounded-boutique border p-4 text-left transition duration-200 motion-reduce:transition-none"
                :class="type === option.key
                    ? 'border-accent bg-accent-soft/30 shadow-boutique'
                    : 'border-edge/70 bg-surface hover:-translate-y-0.5 hover:border-dorado/50 hover:shadow-boutique-soft'"
                :aria-pressed="type === option.key" @click="type = option.key">
                <span class="absolute right-3 top-3 flex h-5 w-5 items-center justify-center rounded-full border transition duration-200"
                    :class="type === option.key ? 'border-accent bg-accent text-on-accent' : 'border-edge bg-surface text-transparent'">
                    <NavIcon name="check" :size="12" />
                </span>

                <span class="flex h-12 w-14 shrink-0 items-center justify-center rounded-xl" :class="metaFor(option.key).chip">
                    <UniverseTypeArt :type="option.key" :class="metaFor(option.key).art" />
                </span>

                <span class="min-w-0 pt-0.5">
                    <span class="block text-sm font-semibold text-ink">{{ option.label }}</span>
                    <span class="mt-0.5 block text-xs text-ink-muted">{{ t(metaFor(option.key).desc) }}</span>
                </span>
            </button>
        </div>
        <p v-if="error" class="mt-1 text-xs text-danger">{{ error }}</p>
    </div>
</template>
