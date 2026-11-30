<script setup>
import { usePage } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import NavIcon from './NavIcon.vue';
import { useI18n } from '@/i18n';

defineProps({
    compact: { type: Boolean, default: false },
});

const { t } = useI18n();
const page = usePage();

const currentTheme = computed(() =>
    page.props.auth?.user?.theme === 'dark' ? 'dark' : 'light'
);

watch(currentTheme, (theme) => {
    document.documentElement.dataset.theme = theme;
});

function toggle() {
    const next = currentTheme.value === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = next;

    router.patch('/settings/theme', { theme: next }, {
        preserveScroll: true,
        onError: () => {
            document.documentElement.dataset.theme = currentTheme.value;
            // eslint-disable-next-line no-console
            console.error(t('ui.theme_error'));
        },
    });
}
</script>

<template>
    <label class="theme-toggle" :class="{ 'theme-toggle--dark': currentTheme === 'dark', 'theme-toggle--compact': compact }">
        <input type="checkbox" class="sr-only" role="switch" :checked="currentTheme === 'dark'"
            :aria-checked="currentTheme === 'dark'"
            :aria-label="currentTheme === 'dark' ? t('ui.theme_to_light') : t('ui.theme_to_dark')"
            @change="toggle">

        <span class="theme-toggle__track" aria-hidden="true">
            <span class="theme-toggle__glow"></span>

            <span class="theme-toggle__spark theme-toggle__spark--one">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l1.6 8.4L22 12l-8.4 1.6L12 22l-1.6-8.4L2 12l8.4-1.6z" /></svg>
            </span>
            <span class="theme-toggle__spark theme-toggle__spark--two">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l1.6 8.4L22 12l-8.4 1.6L12 22l-1.6-8.4L2 12l8.4-1.6z" /></svg>
            </span>
            <span class="theme-toggle__spark theme-toggle__spark--three">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l1.6 8.4L22 12l-8.4 1.6L12 22l-1.6-8.4L2 12l8.4-1.6z" /></svg>
            </span>

            <span class="theme-toggle__thumb">
                <NavIcon name="sun" :size="compact ? 13 : 17" class="theme-toggle__icon theme-toggle__icon--sun" />
                <NavIcon name="moon" :size="compact ? 12 : 16" class="theme-toggle__icon theme-toggle__icon--moon" />
            </span>

            <span class="theme-toggle__opposite">
                <NavIcon name="moon" :size="compact ? 11 : 13" class="theme-toggle__opposite-moon" />
                <NavIcon name="sun" :size="compact ? 11 : 13" class="theme-toggle__opposite-sun" />
            </span>
        </span>
    </label>
</template>

<style scoped>
.theme-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    cursor: pointer;
}

.theme-toggle__track {
    position: relative;
    display: flex;
    align-items: center;
    width: 7rem;
    height: 2.5rem;
    padding: 0 0.35rem;
    border-radius: 999px;
    border: 1px solid color-mix(in srgb, var(--color-dorado) 55%, transparent);
    background: linear-gradient(
        135deg,
        color-mix(in srgb, var(--color-crema) 82%, var(--color-laton)) 0%,
        var(--color-pergamino) 55%,
        color-mix(in srgb, var(--color-laton) 55%, var(--color-crema)) 100%
    );
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.6),
        inset 0 -2px 6px rgba(107, 79, 58, 0.15),
        0 4px 10px -6px rgba(43, 38, 32, 0.35);
    overflow: hidden;
    transition: background 300ms ease, border-color 300ms ease, box-shadow 300ms ease;
}

.theme-toggle--dark .theme-toggle__track {
    border-color: color-mix(in srgb, var(--color-login-gold) 60%, transparent);
    background: linear-gradient(
        135deg,
        color-mix(in srgb, var(--color-login-purple) 55%, var(--color-login-night)) 0%,
        var(--color-login-deep) 58%,
        var(--color-login-night) 100%
    );
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.08),
        inset 0 -2px 8px rgba(0, 0, 0, 0.5),
        0 4px 12px -6px rgba(0, 0, 0, 0.6);
}

.theme-toggle__glow {
    position: absolute;
    inset: 0;
    border-radius: inherit;
    pointer-events: none;
    background: radial-gradient(
        circle at 20% 50%,
        color-mix(in srgb, var(--color-login-gold) 22%, transparent),
        transparent 65%
    );
    transition: background 300ms ease;
}

.theme-toggle__thumb {
    position: absolute;
    left: 0.3rem;
    top: 50%;
    z-index: 2;
    display: flex;
    height: 2rem;
    width: 2rem;
    align-items: center;
    justify-content: center;
    transform: translate(0, -50%);
    border-radius: 999px;
    border: 1px solid color-mix(in srgb, var(--color-dorado) 70%, transparent);
    color: color-mix(in srgb, var(--color-madera) 65%, var(--color-dorado));
    background: radial-gradient(
        circle at 35% 30%,
        color-mix(in srgb, var(--color-crema) 92%, white) 0%,
        var(--color-laton) 62%,
        var(--color-dorado) 100%
    );
    box-shadow:
        0 0 12px 2px color-mix(in srgb, var(--color-login-gold) 42%, transparent),
        inset 0 1px 2px rgba(255, 255, 255, 0.7);
    transition:
        transform 300ms cubic-bezier(0.4, 0, 0.2, 1),
        background 300ms ease,
        box-shadow 300ms ease,
        color 300ms ease;
}

.theme-toggle--dark .theme-toggle__thumb {
    transform: translate(4.35rem, -50%);
    border-color: color-mix(in srgb, var(--color-login-gold) 75%, transparent);
    color: var(--color-laton);
    background: radial-gradient(
        circle at 35% 30%,
        color-mix(in srgb, var(--color-login-purple) 60%, var(--color-login-night)) 0%,
        var(--color-login-deep) 68%,
        var(--color-login-night) 100%
    );
    box-shadow:
        0 0 16px 3px color-mix(in srgb, var(--color-login-gold) 40%, transparent),
        inset 0 1px 1px rgba(255, 255, 255, 0.16);
}

.theme-toggle--dark .theme-toggle__glow {
    background: radial-gradient(
        circle at 80% 50%,
        color-mix(in srgb, var(--color-login-gold) 28%, transparent),
        transparent 66%
    );
}

.theme-toggle__icon {
    position: absolute;
    transition: opacity 300ms ease, transform 300ms ease;
}

.theme-toggle__icon--sun {
    opacity: 1;
    transform: scale(1) rotate(0deg);
}

.theme-toggle__icon--moon {
    opacity: 0;
    transform: scale(0.55) rotate(-24deg);
}

.theme-toggle--dark .theme-toggle__icon--sun {
    opacity: 0;
    transform: scale(0.55) rotate(24deg);
}

.theme-toggle--dark .theme-toggle__icon--moon {
    opacity: 1;
    transform: scale(1) rotate(0deg);
}

.theme-toggle__opposite {
    position: absolute;
    right: 0.65rem;
    top: 50%;
    z-index: 1;
    display: flex;
    transform: translateY(-50%);
    color: color-mix(in srgb, var(--color-dorado) 78%, var(--color-tinta));
    opacity: 0.62;
    transition: left 300ms ease, right 300ms ease, color 300ms ease, opacity 300ms ease;
}

.theme-toggle--dark .theme-toggle__opposite {
    right: auto;
    left: 0.65rem;
    color: var(--color-laton);
    opacity: 0.85;
}

.theme-toggle__opposite-moon {
    opacity: 1;
}

.theme-toggle__opposite-sun {
    position: absolute;
    opacity: 0;
}

.theme-toggle--dark .theme-toggle__opposite-moon {
    opacity: 0;
}

.theme-toggle--dark .theme-toggle__opposite-sun {
    opacity: 1;
}

.theme-toggle__spark {
    position: absolute;
    z-index: 1;
    color: color-mix(in srgb, var(--color-dorado) 75%, transparent);
    opacity: 0.55;
    transition: opacity 300ms ease, color 300ms ease;
}

.theme-toggle__spark svg {
    display: block;
    width: 100%;
    height: 100%;
}

.theme-toggle__spark--one {
    left: 2.7rem;
    top: 0.5rem;
    width: 0.5rem;
    height: 0.5rem;
}

.theme-toggle__spark--two {
    left: 3.55rem;
    bottom: 0.55rem;
    width: 0.4rem;
    height: 0.4rem;
}

.theme-toggle__spark--three {
    left: 2.35rem;
    bottom: 0.45rem;
    width: 0.3rem;
    height: 0.3rem;
}

.theme-toggle--dark .theme-toggle__spark {
    color: var(--color-laton);
    opacity: 0.9;
}

.theme-toggle:hover .theme-toggle__track {
    border-color: color-mix(in srgb, var(--color-login-gold) 80%, transparent);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.5),
        inset 0 -2px 6px rgba(107, 79, 58, 0.15),
        0 0 18px -4px color-mix(in srgb, var(--color-login-gold) 55%, transparent);
}

.theme-toggle--dark:hover .theme-toggle__track {
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.08),
        inset 0 -2px 8px rgba(0, 0, 0, 0.5),
        0 0 20px -3px color-mix(in srgb, var(--color-login-gold) 55%, transparent);
}

.theme-toggle input:focus-visible + .theme-toggle__track {
    outline: 2px solid var(--color-ring);
    outline-offset: 3px;
}

.theme-toggle--compact .theme-toggle__track {
    width: 3.75rem;
    height: 2rem;
    padding: 0 0.25rem;
}

.theme-toggle--compact .theme-toggle__thumb {
    left: 0.25rem;
    height: 1.5rem;
    width: 1.5rem;
}

.theme-toggle--compact.theme-toggle--dark .theme-toggle__thumb {
    transform: translate(1.75rem, -50%);
}

.theme-toggle--compact .theme-toggle__opposite {
    right: 0.4rem;
}

.theme-toggle--compact.theme-toggle--dark .theme-toggle__opposite {
    left: 0.4rem;
}

.theme-toggle--compact .theme-toggle__spark {
    display: none;
}

@media (prefers-reduced-motion: reduce) {
    .theme-toggle__track,
    .theme-toggle__thumb,
    .theme-toggle__icon,
    .theme-toggle__opposite,
    .theme-toggle__spark,
    .theme-toggle__glow {
        transition: none;
    }
}
</style>
