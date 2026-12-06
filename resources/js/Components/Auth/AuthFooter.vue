<template>
    <p class="login-register">
        <slot />
    </p>
</template>

<style scoped>
.login-register { margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid color-mix(in srgb, var(--color-login-muted) 34%, transparent); color: var(--color-login-text); font-family: var(--font-serif); font-size: 1.2rem; text-align: center; }
.login-register :deep(a) { color: var(--color-login-gold-light); text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 3px; }
.login-register :deep(a:hover) { color: var(--color-login-text); }
.login-register :deep(a:focus-visible) { outline: 2px solid var(--color-login-gold-light); outline-offset: 4px; }

@media (min-width: 901px) {
    .login-register { margin-top: .65rem; padding-top: .65rem; font-size: .95rem; }
}

@media (min-width: 901px) and (max-height: 780px) {
    .login-register { margin-top: .55rem; padding-top: .55rem; }
}

@media (min-width: 901px) and (max-height: 740px) {
    .login-register { margin-top: .4rem; padding-top: .4rem; }
}
</style>
