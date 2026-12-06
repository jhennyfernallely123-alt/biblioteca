<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import CategoryIcon from './CategoryIcon.vue';
import DecorationCard from './DecorationCard.vue';
import { DECORATION_CATEGORIES, DECORATION_ITEMS } from '@/decorations';
import { DECORATION_SEASONS } from '@/decorationSeasons';
import { useI18n } from '@/i18n';

const props = defineProps({
    decorations: { type: Array, default: () => [] },
    activeSeasonKeys: { type: Array, default: () => [] },
    seasonalKinds: { type: Array, default: () => [] },
    inactiveSeasonalKinds: { type: Array, default: () => [] },
    secondsUntilSeasonChange: { type: Number, default: 0 },
});

const { t } = useI18n();

const activeCategory = ref('all');
const addingKind = ref(null);
const addError = ref('');

const visibleSeasons = computed(() =>
    DECORATION_SEASONS.filter((season) => props.activeSeasonKeys.includes(season.key))
);
const seasonalKindSet = computed(() => new Set(props.seasonalKinds));
const inactiveKindSet = computed(() => new Set(props.inactiveSeasonalKinds));
const permanentItems = computed(() =>
    DECORATION_ITEMS.filter((item) => !seasonalKindSet.value.has(item.kind))
);
const ownedByKind = computed(() => {
    const groups = {};

    props.decorations.forEach((decoration) => {
        groups[decoration.kind] = groups[decoration.kind] ?? [];
        groups[decoration.kind].push(decoration);
    });

    Object.values(groups).forEach((items) => items.sort((a, b) => b.id - a.id));

    return groups;
});
const myItems = computed(() => Object.keys(ownedByKind.value).map((kind) => {
    const category = DECORATION_ITEMS.find((item) => item.kind === kind);
    const season = DECORATION_SEASONS.find((item) => item.objects.includes(kind));

    return {
        kind,
        category: 'mine',
        tone: category?.tone ?? season?.tone ?? 'bg-gradient-to-br from-dorado/15 via-surface to-accent-soft/30',
    };
}));
const filters = computed(() => [
    { key: 'all', icon: 'all' },
    ...DECORATION_CATEGORIES
        .filter((category) => category.items.some((kind) => !seasonalKindSet.value.has(kind)))
        .map(({ key }) => ({ key, icon: key })),
    ...visibleSeasons.value.map((season) => ({
        key: `season:${season.key}`,
        icon: season.key === 'christmas' ? 'christmas' : 'season',
        season,
    })),
    ...(myItems.value.length > 0 ? [{ key: 'mine', icon: 'keepsakes' }] : []),
]);
const displayedSeasons = computed(() => {
    if (activeCategory.value === 'all') {
        return visibleSeasons.value;
    }

    if (!activeCategory.value.startsWith('season:')) {
        return [];
    }

    const selectedKey = activeCategory.value.slice('season:'.length);

    return visibleSeasons.value.filter((season) => season.key === selectedKey);
});
const showPermanentCollection = computed(() => !activeCategory.value.startsWith('season:'));
const visibleItems = computed(() => {
    if (activeCategory.value === 'all') {
        return permanentItems.value;
    }

    if (activeCategory.value === 'mine') {
        return myItems.value;
    }

    if (activeCategory.value.startsWith('season:')) {
        return [];
    }

    return permanentItems.value.filter((item) => item.category === activeCategory.value);
});

let seasonRefreshTimeout = null;
let seasonRefreshRemaining = 0;
let refreshInProgress = false;

function refreshSeasonProps() {
    if (refreshInProgress) {
        return;
    }

    refreshInProgress = true;
    router.reload({
        only: ['activeSeasonKeys', 'seasonalKinds', 'inactiveSeasonalKinds', 'secondsUntilSeasonChange'],
        preserveScroll: true,
        onFinish: () => {
            refreshInProgress = false;
        },
    });
}

function scheduleSeasonRefresh() {
    if (typeof window === 'undefined') {
        return;
    }

    window.clearTimeout(seasonRefreshTimeout);
    seasonRefreshRemaining = Math.max(0, Number(props.secondsUntilSeasonChange) * 1000 + 500);

    if (seasonRefreshRemaining <= 0) {
        return;
    }

    const scheduleChunk = () => {
        const delay = Math.min(seasonRefreshRemaining, 2_000_000_000);
        seasonRefreshRemaining -= delay;
        seasonRefreshTimeout = window.setTimeout(() => {
            if (seasonRefreshRemaining > 0) {
                scheduleChunk();
            } else {
                refreshSeasonProps();
            }
        }, delay);
    };

    scheduleChunk();
}

watch(() => props.secondsUntilSeasonChange, scheduleSeasonRefresh, { immediate: true });

watch(visibleSeasons, (seasons) => {
    if (activeCategory.value.startsWith('season:')) {
        const selectedKey = activeCategory.value.slice('season:'.length);

        if (!seasons.some((season) => season.key === selectedKey)) {
            activeCategory.value = 'all';
        }
    }
});

watch(myItems, (items) => {
    if (activeCategory.value === 'mine' && items.length === 0) {
        activeCategory.value = 'all';
    }
});

watch(filters, (options) => {
    if (!options.some((option) => option.key === activeCategory.value)) {
        activeCategory.value = 'all';
    }
});

function rowsFor(kind) {
    return ownedByKind.value[kind] ?? [];
}

function placedRows(kind) {
    return rowsFor(kind).filter((decoration) => decoration.shelf_id !== null);
}

function inventoryRows(kind) {
    return rowsFor(kind).filter((decoration) => decoration.shelf_id === null);
}

function placedCount(kind) {
    return placedRows(kind).length;
}

function availableCount(kind) {
    return inventoryRows(kind).length;
}

function placedId(kind) {
    return placedRows(kind)[0]?.id ?? null;
}

function inventoryId(kind) {
    return inventoryRows(kind)[0]?.id ?? null;
}

function canObtain(kind) {
    if (placedCount(kind) > 0 || availableCount(kind) > 0) {
        return false;
    }

    if (inactiveKindSet.value.has(kind)) {
        return false;
    }

    return true;
}

function nameFor(kind) {
    return t(`ui.decoration_${kind}`);
}

function filterLabel(key) {
    if (key === 'all') {
        return t('ui.decoration_filter_all');
    }

    if (key === 'mine') {
        return t('ui.decoration_filter_mine');
    }

    if (key.startsWith('season:')) {
        const season = visibleSeasons.value.find((item) => item.key === key.slice('season:'.length));

        return season ? t(season.label) : '';
    }

    return t(`ui.decoration_category_${key}`);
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
    addError.value = '';

    router.post(
        '/decorations',
        { kind, color: 'cream' },
        {
            preserveScroll: true,
            onError: (errors) => {
                addError.value = errors.kind ?? t('ui.decoration_add_error');
            },
            onFinish: () => {
                addingKind.value = null;
            },
        }
    );
}

function unplace(id) {
    router.patch(`/decorations/${id}/unplace`, {}, { preserveScroll: true });
}

function destroy(id) {
    const decoration = props.decorations.find((item) => item.id === id);

    if (!decoration) {
        return;
    }

    const name = nameFor(decoration.kind);

    if (typeof window !== 'undefined' && !window.confirm(t('ui.decoration_permanent_delete_confirm', { name }))) {
        return;
    }

    router.delete(`/decorations/${id}`, { preserveScroll: true });
}

onBeforeUnmount(() => {
    if (typeof window !== 'undefined') {
        window.clearTimeout(seasonRefreshTimeout);
    }
});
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
                    v-for="option in filters"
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
                    <CategoryIcon :name="option.icon" class="h-4 w-4" />
                    <span>{{ filterLabel(option.key) }}</span>
                </button>
            </div>
        </section>

        <p v-if="addError" role="alert" class="rounded-xl border border-danger/30 bg-danger/5 px-4 py-3 text-sm text-danger">
            {{ addError }}
        </p>

        <template v-if="displayedSeasons.length > 0">
            <section
                v-for="season in displayedSeasons"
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
                        :available-count="availableCount(item.kind)"
                        :placed-id="placedId(item.kind)"
                        :inventory-id="inventoryId(item.kind)"
                        :can-obtain="canObtain(item.kind)"
                        :adding="addingKind === item.kind"
                        @add="add"
                        @unplace="unplace"
                        @delete="destroy"
                    />
                </div>
            </section>
        </template>

        <section v-if="showPermanentCollection" class="space-y-4">
            <h2 class="font-serif text-2xl text-heading">
                {{ activeCategory === 'mine' ? t('ui.decoration_filter_mine') : t('ui.decorations_collection') }}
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
                    :available-count="availableCount(item.kind)"
                    :placed-id="placedId(item.kind)"
                    :inventory-id="inventoryId(item.kind)"
                    :can-obtain="canObtain(item.kind)"
                    :adding="addingKind === item.kind"
                    @add="add"
                    @unplace="unplace"
                    @delete="destroy"
                />
            </div>
        </section>
    </div>
</template>
