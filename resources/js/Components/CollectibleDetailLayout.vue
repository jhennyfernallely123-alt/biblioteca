<script setup>
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';
import MagicSparkle from './MagicSparkle.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    show: { type: Boolean, default: false },
    kicker: { type: String, required: true },
    rarity: { type: String, default: 'comun' },
    name: { type: String, required: true },
    subtitle: { type: String, required: true },
    quote: { type: String, required: true },
});

const emit = defineEmits(['close']);

const { t } = useI18n();

const panel = ref(null);
const rarityKey = computed(() => (['comun', 'rara', 'epica'].includes(props.rarity) ? props.rarity : 'comun'));
const rarityLabel = computed(() => t(`ui.album_rarity_${rarityKey.value}`));

let previousFocus = null;
let scrollLock = null;

function lockScroll() {
    if (scrollLock || typeof document === 'undefined') {
        return;
    }

    const body = document.body;
    const root = document.documentElement;
    const scrollbarWidth = window.innerWidth - root.clientWidth;

    scrollLock = {
        scrollY: window.scrollY,
        bodyOverflow: body.style.overflow,
        bodyPaddingRight: body.style.paddingRight,
        rootOverflow: root.style.overflow,
    };

    body.style.overflow = 'hidden';
    root.style.overflow = 'hidden';

    if (scrollbarWidth > 0) {
        body.style.paddingRight = `${scrollbarWidth}px`;
    }
}

function unlockScroll() {
    if (!scrollLock) {
        return;
    }

    const body = document.body;
    const root = document.documentElement;
    const { scrollY, bodyOverflow, bodyPaddingRight, rootOverflow } = scrollLock;

    body.style.overflow = bodyOverflow;
    body.style.paddingRight = bodyPaddingRight;
    root.style.overflow = rootOverflow;
    scrollLock = null;

    window.scrollTo(0, scrollY);
}

function close() {
    emit('close');
}

function onKeydown(event) {
    if (!props.show) {
        return;
    }

    if (event.key === 'Escape') {
        event.preventDefault();
        close();
        return;
    }

    if (event.key !== 'Tab' || !panel.value) {
        return;
    }

    const focusable = [...panel.value.querySelectorAll('button:not([disabled]), [href], input, select, textarea, [tabindex]:not([tabindex="-1"])')];

    if (!focusable.length) {
        event.preventDefault();
        panel.value.focus();
        return;
    }

    const first = focusable[0];
    const last = focusable[focusable.length - 1];

    if (event.shiftKey && (document.activeElement === first || !panel.value.contains(document.activeElement))) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
    }
}

watch(() => props.show, async (show) => {
    if (show) {
        lockScroll();
        previousFocus = typeof document !== 'undefined' ? document.activeElement : null;
        document.addEventListener('keydown', onKeydown);
        await nextTick();
        panel.value?.focus();
    } else {
        document.removeEventListener('keydown', onKeydown);
        previousFocus?.focus?.();
        previousFocus = null;
        unlockScroll();
    }
}, { immediate: true });

onBeforeUnmount(() => {
    document.removeEventListener('keydown', onKeydown);
    unlockScroll();
});
</script>

<template>
    <Teleport to="body">
        <div v-if="show"
            class="fixed inset-0 z-[100] flex h-[100dvh] items-center justify-center overflow-hidden bg-scrim/60 p-4 backdrop-blur-sm"
            @click.self="close">
            <div ref="panel" role="dialog" aria-modal="true" aria-labelledby="album-detail-title" tabindex="-1"
                class="animate-popIn relative max-h-[calc(100dvh-2rem)] w-full max-w-[460px] overflow-x-hidden overflow-y-auto overscroll-contain rounded-[22px] border border-dorado/35 bg-gradient-to-br from-surface via-surface to-accent-soft/25 p-5 shadow-modal focus:outline-none focus:ring-0 focus-visible:outline-none focus-visible:ring-0 focus-visible:ring-offset-0 sm:p-7">
            <span class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <span class="absolute -right-20 -top-24 h-52 w-52 rounded-full bg-dorado/15 blur-3xl"></span>
            </span>

            <button type="button"
                class="absolute right-4 top-4 z-20 flex h-10 w-10 items-center justify-center rounded-pill border border-dorado/40 bg-surface/85 text-ink-muted transition duration-200 hover:border-dorado hover:text-dorado motion-reduce:transition-none"
                :aria-label="t('ui.album_close')" @click="close">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round" />
                </svg>
            </button>

            <div class="relative flex flex-col items-center text-center">
                <p
                    class="flex items-center justify-center gap-1.5 px-2 pt-1 text-[9px] font-medium uppercase tracking-[0.18em] text-dorado sm:gap-2.5 sm:px-0 sm:text-[10px] sm:tracking-[0.28em]">
                    <MagicSparkle :size="10" />
                    <span>{{ kicker }}</span>
                    <MagicSparkle :size="10" />
                </p>

                <slot name="visual"></slot>

                <span
                    class="mt-4 inline-flex items-center gap-1.5 rounded-pill border px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.14em]"
                    :class="{
                        'border-salvia/35 bg-salvia/15 text-ink': rarityKey === 'comun',
                        'border-tertiary/30 bg-tertiary/10 text-tertiary': rarityKey === 'rara',
                        'border-dorado/45 bg-dorado/15 text-warning shadow-[0_0_20px_-10px_var(--color-dorado)]': rarityKey === 'epica',
                    }">
                    <svg v-if="rarityKey === 'comun'" class="h-3.5 w-3.5 text-salvia" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path d="M6 3h12l3 6-9 12L3 9l3-6Z" stroke-linejoin="round" />
                        <path d="M3 9h18M9 3l3 18M15 3l-3 18" stroke-linejoin="round" />
                    </svg>
                    <svg v-else-if="rarityKey === 'rara'" class="h-3.5 w-3.5 text-tertiary" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path d="M12 3l2 6 6 2-6 2-2 6-2-6-6-2 6-2 2-6Z" stroke-linejoin="round" />
                        <path d="M19 17l.7 2.3L22 20l-2.3.7L19 23l-.7-2.3L16 20l2.3-.7L19 17Z"
                            stroke-linejoin="round" />
                    </svg>
                    <svg v-else class="h-3.5 w-3.5 text-dorado" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.6" aria-hidden="true">
                        <path d="M4 8l4 4 4-7 4 7 4-4v9H4V8Z" stroke-linejoin="round" />
                    </svg>
                    {{ rarityLabel }}
                </span>

                <h3 id="album-detail-title" class="mt-3 font-serif text-3xl leading-tight text-heading">
                    {{ name }}
                </h3>
                <p class="mt-1 text-sm text-ink-muted">{{ subtitle }}</p>

                <div class="mt-4 flex w-full items-center gap-3" aria-hidden="true">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent via-dorado/40 to-dorado/60"></span>
                    <MagicSparkle :size="14" class="text-dorado" />
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent via-dorado/40 to-dorado/60"></span>
                </div>

                <p class="mt-4 max-w-[19rem] font-serif text-sm italic leading-relaxed text-ink-muted">
                    {{ quote }}
                </p>

                <div class="mt-5 w-full">
                    <slot name="action"></slot>
                </div>

                <p class="mt-4 flex items-center justify-center gap-2 text-[10px] uppercase tracking-[0.2em] text-ink-soft">
                    <MagicSparkle :size="10" class="text-dorado/70" />
                    <span>{{ t('ui.album_personal_treasure') }}</span>
                    <MagicSparkle :size="10" class="text-dorado/70" />
                </p>
            </div>
        </div>
    </div>
    </Teleport>
</template>

<style>
.animate-popIn {
    animation: popIn 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
}

@keyframes popIn {
    0% {
        transform: scale(0.94);
        opacity: 0;
    }
    80% {
        transform: scale(1.015);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

@media (prefers-reduced-motion: reduce) {
    .animate-popIn {
        animation: none;
    }
}
</style>
