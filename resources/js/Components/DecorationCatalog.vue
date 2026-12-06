<script setup>
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import CategoryIcon from './CategoryIcon.vue';
import DecorationCard from './DecorationCard.vue';
import { DECORATION_CATEGORIES, DECORATION_ITEMS } from '@/decorations';
import { DECORATION_SEASONS, activeSeasonsFor } from '@/decorationSeasons';
import { useI18n } from '@/i18n';

const props = defineProps({
    decorations: { type: Array, default: () => [] },
    isMaster: { type: Boolean, default: false },
});

const { t } = useI18n();

const FILTERS = [
    { key: 'all' },
    ...DECORATION_CATEGORIES.map(({ key }) => ({ key })),
];

const activeCategory = ref('all');
const addingKind = ref(null);

const visibleItems = computed(() => {
    if (activeCategory.value === 'all') {
        return DECORATION_ITEMS;
    }

    return DECORATION_ITEMS.filter((item) => item.category === activeCategory.value);
});

const visibleSeasons = computed(() =>
    props.isMaster ? DECORATION_SEASONS : activeSeasonsFor()
);

const showSeasons = computed(
    () => activeCategory.value === 'all' && visibleSeasons.value.length > 0
);

const placedByKind = computed(() => {
    const groups = {};

    props.decorations.forEach((decoration) => {
        groups[decoration.kind] = groups[decoration.kind] ?? [];
        groups[decoration.kind].push(decoration);
    });

    Object.values(groups).forEach((items) => items.sort((a, b) => b.id - a.id));

    return groups;
});

function placedCount(kind) {
    return (placedByKind.value[kind] ?? []).length;
}

function nameFor(kind) {
    return t(`ui.decoration_${kind}`);
}

function filterLabel(key) {
    return key === 'all'
        ? t('ui.decoration_filter_all')
        : t(`ui.decoration_category_${key}`);
}

function sectionItems(season) {
    return season.objects.map((kind) => ({
        kind,
        name: nameFor(kind),
        tone: season.tone,
    }));
}

function add(kind) {
    if (addingKind.value !== null) {
        return;
    }

    addingKind.value = kind;

    router.post(
        '/decorations',
        { kind, color: 'cream' },
        {
            preserveScroll: true,
            onFinish: () => {
                addingKind.value = null;
            },
        }
    );
}

function removeLast(kind) {
    const [decoration] = placedByKind.value[kind] ?? [];

    if (decoration) {
        router.delete(`/decorations/${decoration.id}`, { preserveScroll: true });
    }
}
</script>

<template>
    <div class="space-y-5">
        <section
            class="rounded-boutique border border-edge/60 bg-surface/70 p-3 shadow-boutique-soft backdrop-blur-sm sm:p-4"
        >
            <div
                class="flex flex-wrap gap-2"
                role="group"
                :aria-label="t('ui.decoration_categories')"
            >
                <button
                    v-for="option in FILTERS"
                    :key="option.key"
                    type="button"
                    class="inline-flex shrink-0 items-center gap-2 rounded-pill border px-3.5 py-2 text-xs font-medium transition duration-200 motion-reduce:transition-none"
                    :class="
                        activeCategory === option.key
                            ? 'border-accent bg-accent text-on-accent shadow-glow-accent'
                            : 'border-edge bg-surface text-ink-muted hover:border-accent hover:text-accent'
                    "
                    :data-category-filter="option.key"
                    :aria-pressed="activeCategory === option.key"
                    @click="activeCategory = option.key"
                >
                    <CategoryIcon :name="option.key" class="h-4 w-4" />
                    <span>{{ filterLabel(option.key) }}</span>
                </button>
            </div>
        </section>

        <template v-if="showSeasons">
            <div
                v-if="isMaster"
                class="flex items-center justify-between gap-3 rounded-boutique border border-dorado/30 bg-dorado/10 px-4 py-3"
            >
                <p class="text-sm text-ink">
                    {{ t('ui.decorations_season_preview') }}
                </p>
                <span class="rounded-pill border border-dorado/40 bg-surface px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-dorado">
                    {{ t('ui.decorations_season_preview_badge') }}
                </span>
            </div>

            <section
                v-for="season in visibleSeasons"
                :key="season.key"
                class="space-y-4"
                :data-decoration-season="season.key"
            >
                <div class="rounded-boutique border border-dorado/25 bg-surface/70 p-4 shadow-boutique-soft sm:p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-dorado">
                                {{ t('ui.decorations_season_label') }}
                            </p>
                            <h2 class="mt-1 font-serif text-2xl text-heading">
                                {{ t(season.label) }}
                            </h2>
                            <p class="mt-1 max-w-2xl text-sm text-ink-muted">
                                {{ t(season.description) }}
                            </p>
                        </div>
                        <span class="self-start rounded-pill border border-dorado/40 bg-surface px-3 py-1.5 text-xs text-ink-muted">
                            {{ t(season.dates) }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    <DecorationCard
                        v-for="item in sectionItems(season)"
                        :key="`${season.key}-${item.kind}`"
                        :kind="item.kind"
                        :name="item.name"
                        :tone="item.tone"
                        :placed-count="placedCount(item.kind)"
                        :adding="addingKind === item.kind"
                        @add="add"
                        @remove="removeLast"
                    />
                </div>
            </section>
        </template>

        <section class="space-y-4">
            <h2 class="font-serif text-2xl text-heading">
                {{ t('ui.decorations_collection') }}
            </h2>

            <p
                v-if="visibleItems.length === 0"
                class="rounded-boutique border border-dashed border-edge bg-surface/60 px-4 py-8 text-center text-sm text-ink-muted"
            >
                {{ t('ui.decoration_filter_empty') }}
            </p>

            <div
                v-else
                class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
            >
                <DecorationCard
                    v-for="item in visibleItems"
                    :key="item.kind"
                    :kind="item.kind"
                    :name="nameFor(item.kind)"
                    :tone="item.tone"
                    :placed-count="placedCount(item.kind)"
                    :adding="addingKind === item.kind"
                    @add="add"
                    @remove="removeLast"
                />
            </div>
        </section>
    </div>
</template>
