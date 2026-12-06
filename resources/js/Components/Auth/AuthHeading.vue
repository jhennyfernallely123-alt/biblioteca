<script setup>
defineProps({
    title: {
        type: String,
        required: true,
    },
    subtitle: {
        type: String,
        default: '',
    },
    description: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <header class="login-heading">
        <div class="login-heading__ornament" aria-hidden="true">
            <span />
            <svg viewBox="0 0 48 36" fill="none">
                <path d="M24 30C17 24 10 23 3 25V6c9-2 16 0 21 6 5-6 12-8 21-6v19c-7-2-14-1-21 5Zm0-18v18M6 9c7-1 12 1 15 5m21-5c-7-1-12 1-15 5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
            </svg>
            <span />
        </div>
        <h1>{{ title }}</h1>
        <p v-if="subtitle">{{ subtitle }}</p>
        <p v-if="description" class="login-heading__description">{{ description }}</p>
    </header>
</template>

<style scoped>
.login-heading {
    margin-bottom: 1.8rem;
    text-align: center;
}

.login-heading__ornament {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    color: var(--color-login-gold-light);
}

.login-heading__ornament span {
    width: min(25%, 108px);
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--color-login-gold));
}

.login-heading__ornament span:last-child {
    transform: rotate(180deg);
}

.login-heading__ornament svg {
    width: 42px;
    height: 34px;
}

.login-heading h1 {
    margin-top: .7rem;
    color: var(--color-login-text);
    font-family: var(--font-serif);
    font-size: clamp(2.9rem, 4vw, 4rem);
    font-weight: 500;
    line-height: 1;
}

.login-heading p {
    margin-top: .35rem;
    color: var(--color-login-muted);
    font-family: var(--font-serif);
    font-size: clamp(1.3rem, 2vw, 1.7rem);
}

.login-heading p.login-heading__description {
    margin-top: .25rem;
    font-size: 1.05rem;
    line-height: 1.35;
}

@media (max-width: 900px) {
    .login-heading { margin-bottom: 1.1rem; }
    .login-heading h1 { font-size: 3rem; }
}

@media (max-width: 480px) {
    .login-heading h1 { font-size: 2.7rem; }
}

@media (min-width: 901px) {
    .login-heading { margin-bottom: .8rem; }
    .login-heading__ornament { gap: .75rem; }
    .login-heading__ornament svg { width: 34px; height: 28px; }
    .login-heading h1 { margin-top: .4rem; font-size: 2.2rem; }
    .login-heading p { margin-top: .2rem; font-size: 1.15rem; }
}

@media (min-width: 901px) and (max-height: 780px) {
    .login-heading { margin-bottom: .6rem; }
    .login-heading__ornament svg { width: 30px; height: 24px; }
    .login-heading h1 { font-size: 2rem; }
    .login-heading p { font-size: 1.05rem; }
}
</style>
