<script setup>
import { router } from '@inertiajs/vue3';

defineProps({
    label: {
        type: String,
        required: true,
    },
});

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <button type="button" class="login-logout" @click="logout">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M9 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4" stroke-linecap="round" />
            <path d="m15 8 4 4-4 4m4-4H9" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <span>{{ label }}</span>
    </button>
</template>

<style scoped>
.login-logout {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .45rem;
    min-height: 44px;
    margin: 1rem auto 0;
    padding: .35rem .75rem;
    border: 0;
    background: transparent;
    color: var(--color-login-gold-light);
    font-family: var(--font-serif);
    font-size: 1.05rem;
    text-decoration: underline;
    text-decoration-thickness: 1px;
    text-underline-offset: 3px;
    cursor: pointer;
}
.login-logout svg { width: 18px; height: 18px; }
.login-logout:hover { color: var(--color-login-text); }
.login-logout:focus-visible { outline: 2px solid var(--color-login-gold-light); outline-offset: 3px; }

@media (min-width: 901px) {
    .login-logout { min-height: 40px; margin-top: .5rem; font-size: .98rem; }
}

@media (min-width: 901px) and (max-height: 780px) {
    .login-logout { min-height: 38px; margin-top: .35rem; }
}
</style>
