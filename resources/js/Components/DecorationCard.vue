<script setup>
import DecorationArt from './DecorationArt.vue';
import NavIcon from './NavIcon.vue';
import { useI18n } from '@/i18n';

defineProps({
    kind: { type: String, required: true },
    name: { type: String, required: true },
    tone: { type: String, required: true },
    placedCount: { type: Number, default: 0 },
    availableCount: { type: Number, default: 0 },
    placedId: { type: Number, default: null },
    inventoryId: { type: Number, default: null },
    canObtain: { type: Boolean, default: false },
    adding: { type: Boolean, default: false },
});

const emit = defineEmits(['add', 'unplace', 'delete']);
const { t } = useI18n();
</script>

<template>
    <article
        class="group flex min-w-0 flex-col overflow-hidden rounded-boutique border border-edge/60 bg-surface shadow-boutique-soft transition duration-300 hover:-translate-y-1 hover:border-dorado/40 hover:shadow-boutique motion-reduce:transform-none motion-reduce:transition-none"
        :data-decoration-card="kind"
    >
        <div
            class="relative m-2 flex aspect-square items-center justify-center overflow-hidden rounded-[16px] p-5 transition duration-300 sm:p-6"
            :class="tone"
        >
            <span
                class="pointer-events-none absolute inset-x-10 bottom-5 h-5 rounded-full bg-scrim/10 blur-md"
                aria-hidden="true"
            ></span>
            <DecorationArt
                :kind="kind"
                class="relative z-10 transition duration-300 group-hover:scale-[1.03] motion-reduce:transform-none motion-reduce:transition-none"
            />
        </div>

        <div class="flex flex-1 flex-col px-2 pb-2">
            <h3
                data-decoration-name
                :data-kind="kind"
                class="line-clamp-2 min-h-[2.5rem] px-2 text-center font-serif text-lg leading-tight text-ink"
            >
                {{ name }}
            </h3>

            <p
                v-if="placedCount || availableCount"
                class="mt-1 flex flex-wrap justify-center gap-x-3 gap-y-1 px-2 text-center text-[11px] font-medium text-ink-muted"
            >
                <span v-if="placedCount">{{ t('ui.decoration_placed_count', { count: placedCount }) }}</span>
                <span v-if="availableCount">{{ t('ui.decoration_available_count', { count: availableCount }) }}</span>
            </p>

            <div class="mt-auto flex flex-col gap-1.5 px-1 pt-3">
                <button
                    v-if="canObtain"
                    type="button"
                    class="inline-flex w-full items-center justify-center gap-1.5 rounded-pill bg-accent px-3 py-2.5 text-xs font-semibold text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong disabled:cursor-wait disabled:opacity-60 motion-reduce:transition-none"
                    :disabled="adding"
                    :data-decoration-add="kind"
                    @click="emit('add', kind)"
                >
                    <NavIcon name="plus" :size="14" />
                    {{ t('ui.decoration_add') }}
                </button>

                <button
                    v-if="availableCount"
                    type="button"
                    class="inline-flex w-full items-center justify-center gap-1.5 rounded-pill bg-accent px-3 py-2.5 text-xs font-semibold text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong disabled:cursor-wait disabled:opacity-60 motion-reduce:transition-none"
                    :disabled="adding"
                    :data-decoration-place="kind"
                    @click="emit('add', kind)"
                >
                    <NavIcon name="plus" :size="14" />
                    {{ t('ui.decoration_place') }}
                </button>

                <button
                    v-if="placedCount"
                    type="button"
                    class="inline-flex w-full items-center justify-center gap-1.5 rounded-pill border border-accent/50 px-3 py-2.5 text-xs font-semibold text-accent transition duration-200 hover:bg-accent/10 motion-reduce:transition-none"
                    :data-decoration-unplace="placedId"
                    @click="emit('unplace', placedId)"
                >
                    <NavIcon name="reset" :size="14" />
                    {{ t('ui.decoration_unplace') }}
                </button>

                <button
                    v-if="inventoryId"
                    type="button"
                    class="inline-flex w-full items-center justify-center gap-1.5 rounded-pill border border-danger/50 px-3 py-2.5 text-xs font-semibold text-danger transition duration-200 hover:bg-danger/10 motion-reduce:transition-none"
                    :data-decoration-permanent-delete="inventoryId"
                    @click="emit('delete', inventoryId)"
                >
                    <NavIcon name="trash" :size="14" />
                    {{ t('ui.decoration_permanent_delete') }}
                </button>
            </div>
        </div>
    </article>
</template>
