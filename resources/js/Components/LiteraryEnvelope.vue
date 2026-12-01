<script setup>
import { computed } from 'vue';
import CardEmblem from './CardEmblem.vue';

const props = defineProps({
    emblem: { type: String, default: 'star' },
    rarity: { type: String, default: 'comun' },
    locked: { type: Boolean, default: false },
    opening: { type: Boolean, default: false },
    size: { type: String, default: 'md' },
});

const emblemSize = computed(() => (props.size === 'lg' ? 34 : 28));
</script>

<template>
    <span class="literary-envelope" :class="[`literary-envelope--${size}`, {
        'literary-envelope--locked': locked,
        'literary-envelope--opening': opening,
    }]" :data-rarity="rarity">
        <span class="literary-envelope__letter" aria-hidden="true">
            <span class="literary-envelope__letter-lines"></span>
        </span>
        <span class="literary-envelope__fold literary-envelope__fold--left" aria-hidden="true"></span>
        <span class="literary-envelope__fold literary-envelope__fold--right" aria-hidden="true"></span>
        <span class="card-envelope__flap literary-envelope__flap" aria-hidden="true"></span>
        <span class="card-envelope__seal literary-envelope__seal">
            <CardEmblem v-if="!locked" :name="emblem" :size="emblemSize" />
            <span v-else>?</span>
        </span>
        <span v-if="locked" class="literary-envelope__lock" aria-hidden="true">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <rect x="5" y="10" width="14" height="10" rx="2" />
                <path d="M8 10V7a4 4 0 0 1 8 0v3" stroke-linecap="round" />
            </svg>
        </span>
        <span class="literary-envelope__glint" aria-hidden="true"></span>
    </span>
</template>

<style scoped>
.literary-envelope {
    position: relative;
    display: block;
    width: 100%;
    overflow: hidden;
    border-radius: 15px;
    background:
        radial-gradient(circle at 24% 18%, color-mix(in srgb, var(--color-crema) 55%, transparent), transparent 52%),
        linear-gradient(155deg, color-mix(in srgb, var(--color-crema) 70%, var(--color-surface)), color-mix(in srgb, var(--color-pergamino) 70%, var(--color-dorado) 30%));
    box-shadow:
        inset 0 0 0 1px color-mix(in srgb, var(--color-dorado) 22%, transparent),
        inset 0 -16px 22px -18px color-mix(in srgb, var(--color-madera) 34%, transparent);
    perspective: 800px;
}

.literary-envelope::after {
    content: '';
    position: absolute;
    inset: 0;
    z-index: 2;
    pointer-events: none;
    opacity: 0.7;
    background:
        linear-gradient(135deg, transparent 0 49.3%, color-mix(in srgb, var(--color-dorado) 20%, transparent) 49.6% 50%, transparent 50.3%),
        linear-gradient(225deg, transparent 0 49.3%, color-mix(in srgb, var(--color-dorado) 20%, transparent) 49.6% 50%, transparent 50.3%);
}

.literary-envelope__fold {
    position: absolute;
    bottom: 0;
    z-index: 1;
    width: 54%;
    height: 58%;
    pointer-events: none;
    opacity: 0.8;
}

.literary-envelope__fold--left {
    left: 0;
    clip-path: polygon(0 0, 100% 100%, 0 100%);
    background: linear-gradient(to top right, color-mix(in srgb, var(--color-pergamino) 72%, var(--color-dorado) 28%), transparent 52%);
}

.literary-envelope__fold--right {
    right: 0;
    clip-path: polygon(100% 0, 100% 100%, 0 100%);
    background: linear-gradient(to top left, color-mix(in srgb, var(--color-pergamino) 80%, var(--color-dorado) 20%), transparent 52%);
}

.literary-envelope .card-envelope__flap {
    z-index: 3;
    height: 58%;
    border-radius: 14px 14px 0 0;
    background-image: linear-gradient(180deg, color-mix(in srgb, var(--color-pergamino) 88%, var(--color-crema)), color-mix(in srgb, var(--color-pergamino) 74%, var(--color-dorado)));
    transform-origin: 50% 0;
    transition: translate 250ms ease;
}

.literary-envelope .card-envelope__seal {
    z-index: 5;
    width: 54px;
    height: 54px;
    border: 1px solid color-mix(in srgb, var(--color-dorado) 45%, transparent);
    background-image: radial-gradient(circle at 34% 28%, color-mix(in srgb, var(--color-danger-strong) 52%, var(--color-pergamino)), var(--color-danger-strong));
    box-shadow:
        inset 0 2px 5px color-mix(in srgb, var(--color-crema) 30%, transparent),
        inset 0 -5px 8px color-mix(in srgb, var(--color-scrim) 30%, transparent),
        0 7px 14px color-mix(in srgb, var(--color-scrim) 28%, transparent);
    transition: transform 250ms ease, box-shadow 250ms ease, opacity 250ms ease;
}

.literary-envelope__letter {
    position: absolute;
    top: 14%;
    right: 10%;
    left: 10%;
    z-index: 2;
    height: 74%;
    overflow: hidden;
    border: 1px solid color-mix(in srgb, var(--color-dorado) 30%, transparent);
    border-radius: 8px;
    background: linear-gradient(175deg, var(--color-crema), var(--color-pergamino));
    box-shadow: 0 6px 16px -10px color-mix(in srgb, var(--color-scrim) 40%, transparent);
    opacity: 0;
    transform: translateY(22px) scale(0.96);
}

.literary-envelope__letter-lines {
    position: absolute;
    inset: 16% 12%;
    background-image: repeating-linear-gradient(0deg, transparent 0 11px, color-mix(in srgb, var(--color-dorado) 22%, transparent) 11px 12px);
    opacity: 0.55;
}

.literary-envelope__lock {
    position: absolute;
    right: 9px;
    bottom: 9px;
    z-index: 6;
    display: flex;
    width: 24px;
    height: 24px;
    align-items: center;
    justify-content: center;
    border: 1px solid color-mix(in srgb, var(--color-dorado) 30%, transparent);
    border-radius: 999px;
    background: color-mix(in srgb, var(--color-surface) 72%, transparent);
    color: color-mix(in srgb, var(--color-dorado) 70%, var(--color-tinta));
    box-shadow: 0 3px 8px -4px color-mix(in srgb, var(--color-scrim) 35%, transparent);
}

.literary-envelope__glint {
    position: absolute;
    top: 11%;
    right: 10%;
    z-index: 4;
    width: 7px;
    height: 7px;
    background: var(--color-dorado);
    clip-path: polygon(50% 0, 61% 39%, 100% 50%, 61% 61%, 50% 100%, 39% 61%, 0 50%, 39% 39%);
    opacity: 0.55;
    box-shadow: 0 0 10px var(--color-dorado);
}

.literary-envelope[data-rarity='rara'] .literary-envelope__glint {
    background: color-mix(in srgb, var(--color-tertiary) 70%, var(--color-dorado));
    opacity: 0.7;
    box-shadow: 0 0 12px color-mix(in srgb, var(--color-tertiary) 65%, transparent);
}

.literary-envelope[data-rarity='epica'] .literary-envelope__glint {
    width: 11px;
    height: 11px;
    opacity: 0.9;
}

.literary-envelope--locked {
    background:
        radial-gradient(circle at 24% 18%, color-mix(in srgb, var(--color-surface) 45%, transparent), transparent 55%),
        linear-gradient(155deg, color-mix(in srgb, var(--color-crema) 82%, var(--color-surface)), color-mix(in srgb, var(--color-pergamino) 84%, var(--color-dorado) 16%));
    box-shadow:
        inset 0 0 0 1px color-mix(in srgb, var(--color-dorado) 16%, transparent),
        inset 0 -16px 22px -18px color-mix(in srgb, var(--color-madera) 20%, transparent);
}

.literary-envelope--locked::after {
    opacity: 0.45;
}

.literary-envelope--locked .card-envelope__seal {
    border-color: color-mix(in srgb, var(--color-dorado) 55%, transparent);
    background-image: radial-gradient(circle at 34% 28%, color-mix(in srgb, var(--color-crema) 55%, var(--color-dorado)), color-mix(in srgb, var(--color-dorado) 62%, var(--color-madera))) !important;
    color: color-mix(in srgb, var(--color-tinta) 72%, var(--color-dorado)) !important;
    font-family: var(--font-serif);
    font-size: 1.35rem;
    text-shadow: 0 1px 1px color-mix(in srgb, var(--color-crema) 45%, transparent);
}

.literary-envelope--lg {
    overflow: visible;
    border-radius: 18px;
    box-shadow:
        inset 0 0 0 1px color-mix(in srgb, var(--color-dorado) 28%, transparent),
        inset 0 -22px 26px -20px color-mix(in srgb, var(--color-madera) 30%, transparent),
        0 20px 34px -24px color-mix(in srgb, var(--color-scrim) 50%, transparent);
}

.literary-envelope--lg .card-envelope__flap {
    height: 56%;
}

.literary-envelope--lg .card-envelope__seal {
    width: 62px;
    height: 62px;
}

.literary-envelope--lg .literary-envelope__glint {
    width: 10px;
    height: 10px;
    opacity: 0.7;
}

.literary-envelope--opening {
    animation: literary-envelope-lift 1050ms cubic-bezier(0.3, 0.7, 0.2, 1) both;
}

.literary-envelope--opening .card-envelope__flap {
    animation: literary-flap-open 780ms cubic-bezier(0.4, 0.1, 0.2, 1) 280ms both;
    transform-origin: 50% 0;
    transform-style: preserve-3d;
}

.literary-envelope--opening .card-envelope__seal {
    animation: literary-seal-release 620ms cubic-bezier(0.3, 0.7, 0.2, 1) 200ms both;
}

.literary-envelope--opening .literary-envelope__letter {
    animation: literary-letter-rise 560ms cubic-bezier(0.2, 0.8, 0.2, 1) 470ms both;
}

.literary-envelope--opening .literary-envelope__glint {
    animation: literary-glint 520ms ease 150ms both;
}

@keyframes literary-envelope-lift {
    0% {
        transform: translateY(0) scale(1);
    }
    45% {
        transform: translateY(-7px) scale(1.012);
    }
    100% {
        transform: translateY(-2px) scale(1);
    }
}

@keyframes literary-seal-release {
    0% {
        transform: scale(1) rotate(0deg);
        filter: drop-shadow(0 0 0 color-mix(in srgb, var(--color-dorado) 0%, transparent));
    }
    30% {
        transform: scale(1.08) rotate(-2deg);
        filter: drop-shadow(0 0 9px color-mix(in srgb, var(--color-dorado) 70%, transparent));
    }
    100% {
        transform: translateY(-14px) scale(0.75) rotate(9deg);
        filter: drop-shadow(0 0 3px color-mix(in srgb, var(--color-dorado) 25%, transparent));
        opacity: 0;
    }
}

@keyframes literary-flap-open {
    0% {
        transform: rotateX(0deg);
    }
    100% {
        transform: rotateX(-168deg);
    }
}

@keyframes literary-letter-rise {
    0% {
        opacity: 0;
        transform: translateY(22px) scale(0.96);
    }
    100% {
        opacity: 1;
        transform: translateY(-24px) scale(1);
    }
}

@keyframes literary-glint {
    0%,
    100% {
        opacity: 0.6;
        transform: scale(1);
    }
    45% {
        opacity: 1;
        transform: scale(1.5);
    }
}

@media (prefers-reduced-motion: reduce) {
    .literary-envelope--opening,
    .literary-envelope--opening .card-envelope__flap,
    .literary-envelope--opening .card-envelope__seal,
    .literary-envelope--opening .literary-envelope__letter,
    .literary-envelope--opening .literary-envelope__glint {
        animation: none;
    }
}
</style>

<style>
:root[data-theme='dark'] .literary-envelope--md {
    background:
        radial-gradient(circle at 24% 18%, color-mix(in srgb, var(--color-dorado) 8%, transparent), transparent 55%),
        linear-gradient(155deg, color-mix(in srgb, var(--color-surface-raised) 82%, var(--color-dorado) 8%), var(--color-surface-sunken));
    box-shadow:
        inset 0 0 0 1px color-mix(in srgb, var(--color-dorado) 18%, transparent),
        inset 0 -16px 22px -18px var(--color-scrim);
}

:root[data-theme='dark'] .literary-envelope--md .card-envelope__flap {
    background-image: linear-gradient(180deg, color-mix(in srgb, var(--color-surface) 78%, var(--color-dorado) 8%), color-mix(in srgb, var(--color-surface-sunken) 85%, var(--color-dorado) 6%));
}

:root[data-theme='dark'] .literary-envelope--md.literary-envelope--locked {
    background:
        radial-gradient(circle at 18% 12%, color-mix(in srgb, var(--color-dorado) 8%, transparent), transparent 45%),
        linear-gradient(165deg, var(--color-surface-raised), var(--color-surface-sunken));
}

:root[data-theme='dark'] .literary-envelope--md.literary-envelope--locked .card-envelope__seal {
    color: var(--color-surface) !important;
}
</style>
