<script setup>
import { usePage } from '@inertiajs/vue3';
import ArcaneStars from '@/Components/ArcaneStars.vue';
import ThemeSync from '@/Components/ThemeSync.vue';
import { useI18n } from '@/i18n';

defineProps({
    compact: {
        type: Boolean,
        default: false,
    },
    notification: {
        type: Boolean,
        default: false,
    },
});

const page = usePage();
const { t } = useI18n();
const logoUrl = '/logo.png';
</script>

<template>
    <div
        class="bookjhestic-login"
        :class="{
            'bookjhestic-login--compact': compact,
            'bookjhestic-login--notification': notification,
        }"
    >
        <ThemeSync />
        <ArcaneStars class="bookjhestic-login__stars" />

        <div class="bookjhestic-login__decor" aria-hidden="true">
            <span class="bookjhestic-login__arc" />
            <span class="bookjhestic-login__hanging bookjhestic-login__hanging--one" />
            <span class="bookjhestic-login__hanging bookjhestic-login__hanging--two" />
            <span class="bookjhestic-login__hanging bookjhestic-login__hanging--three" />
            <span class="bookjhestic-login__hanging bookjhestic-login__hanging--four" />
            <span class="bookjhestic-login__cloud bookjhestic-login__cloud--left" />
            <span class="bookjhestic-login__cloud bookjhestic-login__cloud--right" />
        </div>

        <section class="bookjhestic-login__brand-side" :aria-label="t('ui.login_brand')">
            <div class="bookjhestic-login__brand-card">
                <span v-for="corner in 4" :key="corner" class="bookjhestic-login__corner" aria-hidden="true" />
                <img class="bookjhestic-login__brand-image" :src="logoUrl" :alt="t('ui.login_logo_alt')" width="1376" height="768" decoding="async" />
            </div>
        </section>

        <main class="bookjhestic-login__form-side">
            <div class="bookjhestic-login__form-inner">
                <div v-if="page.props.flash?.error" role="alert" class="bookjhestic-login__flash">
                    {{ page.props.flash.error }}
                </div>
                <slot />
            </div>
        </main>
    </div>
</template>

<style scoped>
.bookjhestic-login {
    --color-ink: var(--color-login-gold-light);
    --color-accent: var(--color-login-gold);
    --login-night: var(--color-login-night);
    --login-deep: var(--color-login-deep);
    --login-purple: var(--color-login-purple);
    --login-glow: var(--color-login-glow);
    --login-gold: var(--color-login-gold);
    --login-gold-light: var(--color-login-gold-light);
    --login-text: var(--color-login-text);
    --login-muted: var(--color-login-muted);
    position: relative;
    isolation: isolate;
    display: grid;
    grid-template-columns: minmax(0, 52fr) minmax(0, 48fr);
    min-height: 100vh;
    min-height: 100svh;
    min-height: 100dvh;
    width: 100%;
    overflow-x: clip;
    color: var(--login-text);
    background:
        radial-gradient(ellipse at 15% 80%, color-mix(in srgb, var(--login-glow) 32%, transparent), transparent 46%),
        radial-gradient(ellipse at 83% 10%, color-mix(in srgb, var(--login-purple) 40%, transparent), transparent 43%),
        linear-gradient(115deg, var(--login-deep), var(--login-night) 55%, var(--login-deep));
}

.bookjhestic-login__stars {
    position: absolute;
    z-index: -1;
    opacity: .35;
}

.bookjhestic-login__decor {
    position: absolute;
    inset: 0;
    z-index: -1;
    overflow: hidden;
    pointer-events: none;
}

.bookjhestic-login__arc {
    position: absolute;
    top: -15rem;
    left: -12rem;
    width: 33rem;
    height: 32rem;
    border: 2px solid color-mix(in srgb, var(--login-gold) 75%, transparent);
    border-radius: 50%;
    transform: rotate(-26deg);
    box-shadow: 0 0 18px color-mix(in srgb, var(--login-gold) 22%, transparent);
}

.bookjhestic-login__hanging {
    position: absolute;
    top: 0;
    width: 1px;
    height: var(--length);
    background: linear-gradient(var(--login-gold), transparent);
    opacity: .8;
}

.bookjhestic-login__hanging::after {
    content: '✦';
    position: absolute;
    bottom: -10px;
    left: 50%;
    color: var(--login-gold-light);
    font-size: var(--star-size);
    line-height: 1;
    transform: translateX(-50%);
    text-shadow: 0 0 13px var(--login-gold);
    animation: login-twinkle 6s ease-in-out infinite alternate;
}

.bookjhestic-login__hanging--one { left: 4%; --length: 9rem; --star-size: 19px; }
.bookjhestic-login__hanging--two { left: 35%; --length: 3.5rem; --star-size: 13px; }
.bookjhestic-login__hanging--three { left: 53%; --length: 6.5rem; --star-size: 20px; }
.bookjhestic-login__hanging--four { right: 7%; --length: 4rem; --star-size: 21px; }

.bookjhestic-login__cloud {
    position: absolute;
    bottom: -6rem;
    width: 28rem;
    height: 13rem;
    border: 1px solid color-mix(in srgb, var(--login-gold) 55%, transparent);
    border-radius: 65% 55% 0 0;
    background: radial-gradient(ellipse at 40% 0%, var(--login-purple), var(--login-deep) 70%);
    box-shadow: -7rem 2rem 0 -2rem var(--login-deep), 7rem 2rem 0 -2rem var(--login-purple), 0 -8px 28px color-mix(in srgb, var(--login-glow) 25%, transparent);
    opacity: .65;
}
.bookjhestic-login__cloud--left { left: -10rem; }
.bookjhestic-login__cloud--right { right: -12rem; transform: scaleX(-1); }

.bookjhestic-login__brand-side,
.bookjhestic-login__form-side {
    position: relative;
    min-width: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: clamp(1.25rem, 2vw, 2.25rem) clamp(1.5rem, 4vw, 4rem);
}

.bookjhestic-login__brand-card {
    position: relative;
    width: min(100%, 600px);
    padding: 7px;
    border: 2px solid var(--login-gold);
    border-radius: 34px;
    background: radial-gradient(ellipse at 50% 50%, color-mix(in srgb, var(--login-glow) 23%, var(--login-deep)), var(--login-deep) 73%);
    box-shadow: inset 0 0 42px color-mix(in srgb, var(--login-glow) 26%, transparent), 0 0 28px color-mix(in srgb, var(--login-gold) 18%, transparent), 0 30px 70px color-mix(in srgb, var(--login-night) 80%, transparent);
}

.bookjhestic-login__brand-card::before {
    content: '';
    position: absolute;
    inset: 6px;
    border: 1px solid color-mix(in srgb, var(--login-gold-light) 55%, transparent);
    border-radius: 28px;
    pointer-events: none;
}

.bookjhestic-login__corner {
    position: absolute;
    z-index: 1;
    width: 37px;
    height: 37px;
    border-color: var(--login-gold-light);
    border-style: solid;
    pointer-events: none;
}
.bookjhestic-login__corner:nth-child(1) { top: 12px; left: 12px; border-width: 2px 0 0 2px; border-radius: 22px 0 0; }
.bookjhestic-login__corner:nth-child(2) { top: 12px; right: 12px; border-width: 2px 2px 0 0; border-radius: 0 22px 0 0; }
.bookjhestic-login__corner:nth-child(3) { bottom: 12px; left: 12px; border-width: 0 0 2px 2px; border-radius: 0 0 0 22px; }
.bookjhestic-login__corner:nth-child(4) { bottom: 12px; right: 12px; border-width: 0 2px 2px 0; border-radius: 0 0 22px; }

.bookjhestic-login__brand-image {
    display: block;
    width: 100%;
    aspect-ratio: 1.17;
    border-radius: 26px;
    object-fit: cover;
    object-position: center;
    box-shadow: 0 0 34px color-mix(in srgb, var(--login-gold) 20%, transparent);
    animation: login-glow 8s ease-in-out infinite alternate;
}

.bookjhestic-login__form-inner { width: min(100%, 500px); animation: login-appear .7s ease-out both; }
.bookjhestic-login--compact .bookjhestic-login__form-inner { width: min(100%, 440px); margin-block: auto; }
.bookjhestic-login__flash { margin-bottom: 1rem; padding: .8rem 1rem; border: 1px solid var(--login-gold); border-radius: 10px; background: var(--login-deep); color: var(--login-text); }

@keyframes login-appear { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
@keyframes login-glow { to { box-shadow: 0 0 44px color-mix(in srgb, var(--login-gold) 35%, transparent); } }
@keyframes login-twinkle { to { opacity: .38; transform: translateX(-50%) scale(.8); } }

@media (max-width: 900px) {
    .bookjhestic-login { grid-template-columns: 1fr; align-content: start; }
    .bookjhestic-login__brand-side { padding: 1.75rem 1rem .75rem; }
    .bookjhestic-login__brand-card { max-width: 500px; border-radius: 22px; }
    .bookjhestic-login__brand-card::before { border-radius: 16px; }
    .bookjhestic-login__brand-image { aspect-ratio: 1.55; border-radius: 16px; }
    .bookjhestic-login__form-side { align-items: start; padding: 1.25rem 1.25rem 3rem; }
    .bookjhestic-login__cloud { opacity: .3; }
}

@media (max-width: 480px) {
    .bookjhestic-login__brand-side { padding: 1rem .85rem .5rem; }
    .bookjhestic-login__brand-image { aspect-ratio: 1.55; }
    .bookjhestic-login__form-side { padding: 1rem 1.25rem 3rem; }
    .bookjhestic-login__hanging--two, .bookjhestic-login__hanging--three { display: none; }
}

@media (min-width: 901px) and (max-height: 900px) {
    .bookjhestic-login__brand-card { width: min(100%, 560px); }
    .bookjhestic-login--compact .bookjhestic-login__brand-side,
    .bookjhestic-login--compact .bookjhestic-login__form-side { padding-block: .75rem; }
}

@media (min-width: 901px) {
    .bookjhestic-login--notification .bookjhestic-login__form-side { padding-block: .75rem; }
}

@media (min-width: 901px) and (max-height: 780px) {
    .bookjhestic-login__brand-card { width: min(100%, 500px); }
}

@media (min-width: 901px) and (max-height: 740px) {
    .bookjhestic-login__brand-card { width: min(100%, 440px); }
}

@media (prefers-reduced-motion: reduce) {
    .bookjhestic-login__hanging::after, .bookjhestic-login__brand-image, .bookjhestic-login__form-inner { animation: none; }
}
</style>
