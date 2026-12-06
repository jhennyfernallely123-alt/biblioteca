<script setup>
import SocialLoginButtons from '@/Components/SocialLoginButtons.vue';
import { useI18n } from '@/i18n';

defineProps({
    providers: {
        type: Object,
        default: () => ({ google: false }),
    },
});

const { t } = useI18n();
</script>

<template>
    <div class="login-separator"><span />{{ t('ui.login_continue_with') }}<span /></div>
    <SocialLoginButtons
        class="login-social"
        :providers="providers"
        variant="bookjhestic"
    />
</template>

<style scoped>
.login-separator { display: flex; align-items: center; gap: .9rem; margin: 1.5rem 0 1.1rem; color: var(--color-login-text); font-size: .72rem; letter-spacing: .23em; text-align: center; text-transform: uppercase; white-space: nowrap; }
.login-separator span { flex: 1; height: 1px; background: var(--color-login-gold); opacity: .7; }
.login-social :deep(a), .login-social :deep(button) { min-height: 52px; border: 1px solid var(--color-login-gold); border-radius: 12px; background: color-mix(in srgb, var(--color-login-purple) 38%, var(--color-login-night)); color: var(--color-login-text); font-family: var(--font-serif); font-size: 1.2rem; }
.login-social :deep(button:disabled) { border-color: color-mix(in srgb, var(--color-login-muted) 44%, transparent); color: var(--color-login-muted); opacity: .75; }
.login-social :deep(a:hover) { background: var(--color-login-purple); box-shadow: 0 0 16px color-mix(in srgb, var(--color-login-gold) 24%, transparent); }
.login-social :deep(a:focus-visible) { outline: 2px solid var(--color-login-gold-light); outline-offset: 3px; }
.login-social :deep(button span:last-child) { margin-left: auto; padding: .15rem .4rem; font-family: var(--font-sans); font-size: .55rem; }

@media (max-width: 480px) {
    .login-separator { letter-spacing: .12em; }
}

@media (min-width: 901px) {
    .login-separator { margin: .7rem 0 .45rem; }
    .login-social :deep(a), .login-social :deep(button) { min-height: 40px; font-size: .95rem; }
}

@media (min-width: 901px) and (max-height: 780px) {
    .login-separator { margin: .55rem 0 .35rem; }
    .login-social :deep(a), .login-social :deep(button) { min-height: 38px; }
}
</style>
