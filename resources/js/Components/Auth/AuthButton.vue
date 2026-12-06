<script setup>
import PrimaryButton from '@/Components/PrimaryButton.vue';

defineProps({
    label: {
        type: String,
        required: true,
    },
    processingLabel: {
        type: String,
        default: '',
    },
    processing: {
        type: Boolean,
        default: false,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    type: {
        type: String,
        default: 'submit',
    },
});
</script>

<template>
    <PrimaryButton
        :type="type"
        class="login-submit"
        :disabled="disabled || processing"
        :aria-busy="processing"
    >
        <slot name="icon" />
        <span>{{ processing ? (processingLabel || label) : label }}</span>
    </PrimaryButton>
</template>

<style scoped>
.login-submit {
    display: flex;
    width: 100%;
    min-height: 56px;
    gap: .7rem;
    border: 1px solid var(--color-login-gold-light);
    border-radius: 15px;
    background: linear-gradient(180deg, var(--color-login-gold-light), var(--color-login-gold) 62%, color-mix(in srgb, var(--color-login-gold) 82%, var(--color-login-purple)));
    color: var(--color-login-night);
    font-family: var(--font-serif);
    font-size: 1.45rem;
    font-weight: 700;
    box-shadow: 0 9px 24px color-mix(in srgb, var(--color-login-gold) 20%, transparent);
}
.login-submit :deep(svg) { width: 23px; height: 23px; }
.login-submit:hover:not(:disabled) { filter: brightness(1.1); box-shadow: 0 10px 32px color-mix(in srgb, var(--color-login-gold) 37%, transparent); transform: translateY(-1px); }
.login-submit:disabled { cursor: wait; opacity: .68; }
.login-submit:focus-visible { outline: 2px solid var(--color-login-gold-light); outline-offset: 3px; }

@media (min-width: 901px) {
    .login-submit { min-height: 44px; gap: .5rem; font-size: 1.15rem; }
}

@media (min-width: 901px) and (max-height: 780px) {
    .login-submit { min-height: 42px; }
}

@media (prefers-reduced-motion: reduce) {
    .login-submit { transition: none; }
}
</style>
