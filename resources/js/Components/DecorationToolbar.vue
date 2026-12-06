<script setup>
import { computed, nextTick, ref } from 'vue';
import DecorationArt from './DecorationArt.vue';
import NavIcon from './NavIcon.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    decoration: { type: Object, required: true },
    scale: { type: Number, default: 100 },
    shelfOptions: { type: Array, default: () => [] },
    currentBand: { type: [Number, String], default: null },
    placement: { type: String, default: 'above' },
    positionStyle: { type: Object, default: () => ({}) },
    arrowStyle: { type: Object, default: () => ({}) },
});

const emit = defineEmits([
    'close',
    'decrease',
    'increase',
    'capture-scale',
    'preview-scale',
    'save-scale',
    'reset',
    'remove',
    'move',
    'location-toggle',
]);

const { t } = useI18n();
const locationOpen = ref(false);

const name = computed(() => t(`ui.decoration_${props.decoration.kind}`));
const currentShelfLabel = computed(
    () => props.shelfOptions.find((shelf) => shelf.id === props.currentBand)?.label ?? props.shelfOptions[0]?.label ?? ''
);

function onRootPointerDown(event) {
    if (!event.target.closest?.('[data-toolbar-location]')) {
        locationOpen.value = false;
    }
}

async function toggleLocation() {
    locationOpen.value = !locationOpen.value;
    await nextTick();
    emit('location-toggle');
}

function selectShelf(bandId) {
    locationOpen.value = false;
    emit('move', bandId);
}
</script>

<template>
    <Teleport to="body">
        <div
            data-decoration-toolbar
            class="fixed z-[70] rounded-2xl border border-dorado/50 bg-surface/95 p-3 shadow-boutique-soft backdrop-blur-md transition-opacity duration-200 motion-reduce:transition-none"
            :class="placement === 'bottom' ? 'inset-x-3 bottom-3 top-auto' : 'w-[min(22rem,calc(100vw-1.5rem))]'"
            :style="positionStyle"
            role="dialog"
            :aria-label="name"
            @pointerdown="onRootPointerDown"
        >
            <span
                v-if="placement !== 'bottom'"
                class="absolute h-3 w-3 rotate-45 border border-dorado/50 bg-surface"
                :class="placement === 'above' ? '-bottom-[7px] border-l-0 border-t-0' : '-top-[7px] border-b-0 border-r-0'"
                :style="arrowStyle"
                aria-hidden="true"
            ></span>

            <div class="relative z-10 flex items-center gap-2">
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-edge/70 bg-surface-raised p-1">
                    <DecorationArt :kind="decoration.kind" :color="decoration.color" class="h-full w-full" />
                </span>
                <span class="min-w-0 flex-1 truncate font-serif text-sm text-heading">{{ name }}</span>
                <button
                    type="button"
                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-edge text-ink-muted transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none"
                    :aria-label="t('ui.library_close_tools')"
                    :title="t('ui.library_close_tools')"
                    @click="emit('close')"
                >
                    <NavIcon name="close" :size="14" />
                </button>
            </div>

            <div class="relative z-10 mt-3 flex items-center gap-2">
                <label class="sr-only" :for="`toolbar-scale-${decoration.id}`">{{ t('ui.library_decoration_size') }}</label>
                <button
                    type="button"
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-edge text-ink-muted transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none"
                    :aria-label="t('ui.library_decrease_size')"
                    :title="t('ui.library_decrease_size')"
                    @click="emit('decrease')"
                >
                    <NavIcon name="minus" :size="14" />
                </button>
                <input
                    :id="`toolbar-scale-${decoration.id}`"
                    :value="scale"
                    type="range"
                    min="60"
                    max="160"
                    step="5"
                    class="min-w-0 flex-1 accent-accent"
                    @focus="emit('capture-scale')"
                    @pointerdown="emit('capture-scale')"
                    @touchstart="emit('capture-scale')"
                    @input="emit('preview-scale', Number($event.target.value) / 100)"
                    @change="emit('save-scale')"
                >
                <button
                    type="button"
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-edge text-ink-muted transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none"
                    :aria-label="t('ui.library_increase_size')"
                    :title="t('ui.library_increase_size')"
                    @click="emit('increase')"
                >
                    <NavIcon name="plus" :size="14" />
                </button>
                <span class="w-10 shrink-0 text-right text-xs tabular-nums text-ink-muted">{{ scale }}%</span>
            </div>

            <div class="relative z-10 mt-3 flex items-center gap-2 border-t border-edge/60 pt-3">
                <div class="relative min-w-0 flex-1" data-toolbar-location>
                    <button
                        type="button"
                        class="flex w-full items-center justify-between gap-2 rounded-xl border border-edge bg-surface-raised px-2.5 py-1.5 text-start text-xs text-ink transition duration-200 hover:border-accent motion-reduce:transition-none"
                        :aria-expanded="locationOpen"
                        @click="toggleLocation"
                    >
                        <span class="flex min-w-0 flex-col">
                            <span class="text-[9px] uppercase tracking-[0.18em] text-dorado">{{ t('ui.library_location') }}</span>
                            <span class="truncate">{{ currentShelfLabel }}</span>
                        </span>
                        <NavIcon
                            name="down"
                            :size="14"
                            class="shrink-0 transition-transform duration-200 motion-reduce:transition-none"
                            :class="locationOpen ? 'rotate-180' : ''"
                        />
                    </button>
                    <div
                        v-if="locationOpen"
                        class="absolute z-20 max-h-48 w-full overflow-y-auto rounded-xl border border-dorado/50 bg-surface p-1 shadow-boutique-soft"
                        :class="placement === 'below' || placement === 'bottom' ? 'bottom-full mb-2' : 'top-full mt-2'"
                    >
                        <button
                            v-for="shelf in shelfOptions"
                            :key="shelf.id"
                            type="button"
                            class="flex w-full items-center justify-between gap-2 rounded-lg px-2.5 py-2 text-start text-xs transition duration-200 motion-reduce:transition-none"
                            :class="shelf.id === currentBand ? 'bg-accent-soft text-accent' : 'text-ink hover:bg-surface-raised'"
                            @click="selectShelf(shelf.id)"
                        >
                            <span class="truncate">{{ shelf.label }}</span>
                            <NavIcon v-if="shelf.id === currentBand" name="check" :size="13" />
                        </button>
                    </div>
                </div>

                <button
                    type="button"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-edge text-ink-muted transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none"
                    :aria-label="t('ui.library_reset_size')"
                    :title="t('ui.library_reset_size')"
                    @click="emit('reset')"
                >
                    <NavIcon name="reset" :size="15" />
                </button>
                <button
                    type="button"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-danger/50 text-danger transition duration-200 hover:bg-danger/10 motion-reduce:transition-none"
                    :aria-label="t('ui.library_remove_decoration')"
                    :title="t('ui.library_remove_decoration')"
                    @click="emit('remove')"
                >
                    <NavIcon name="trash" :size="15" />
                </button>
            </div>
        </div>
    </Teleport>
</template>
