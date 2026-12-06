<script setup>
import DecorationArt from './DecorationArt.vue';
import NavIcon from './NavIcon.vue';
import { useI18n } from '@/i18n';

defineProps({
    kind: { type: String, required: true },
    name: { type: String, required: true },
    tone: { type: String, required: true },
    placedCount: { type: Number, default: 0 },
    adding: { type: Boolean, default: false },
});

const emit = defineEmits(['add', 'remove']);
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

            <button
                v-if="placedCount"
                type="button"
                class="mt-auto inline-flex w-full items-center justify-center gap-1.5 rounded-pill border border-danger/50 px-3 py-2.5 text-xs font-semibold text-danger transition duration-200 hover:bg-danger/10 motion-reduce:transition-none"
                :data-decoration-remove="kind"
                @click="emit('remove', kind)"
            >
                <NavIcon name="trash" :size="14" />
                {{ t('ui.decoration_remove_button') }}
            </button>

            <button
                v-else
                type="button"
                class="mt-auto inline-flex w-full items-center justify-center gap-1.5 rounded-pill bg-accent px-3 py-2.5 text-xs font-semibold text-on-accent shadow-glow-accent transition duration-200 hover:bg-accent-strong disabled:cursor-wait disabled:opacity-60 motion-reduce:transition-none"
                :disabled="adding"
                :data-decoration-add="kind"
                @click="emit('add', kind)"
            >
                <NavIcon name="plus" :size="14" />
                {{ t('ui.decoration_add') }}
            </button>
        </div>
    </article>
</template>
