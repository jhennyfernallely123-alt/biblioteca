<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PasswordInput from '@/Components/PasswordInput.vue';
import TextInput from '@/Components/TextInput.vue';

defineProps({
    id: {
        type: String,
        required: true,
    },
    label: {
        type: String,
        required: true,
    },
    type: {
        type: String,
        default: 'text',
    },
    icon: {
        type: String,
        default: 'user',
    },
    placeholder: {
        type: String,
        default: '',
    },
    autocomplete: {
        type: String,
        default: undefined,
    },
    autofocus: {
        type: Boolean,
        default: false,
    },
    required: {
        type: Boolean,
        default: true,
    },
    maxlength: {
        type: [String, Number],
        default: undefined,
    },
    help: {
        type: String,
        default: '',
    },
    error: {
        type: String,
        default: '',
    },
});

const model = defineModel();
</script>

<template>
    <div class="login-field">
        <InputLabel :for="id" :value="label" />
        <div class="login-field__control">
            <svg v-if="icon === 'mail'" class="login-field__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <rect x="3" y="5" width="18" height="14" rx="2" />
                <path d="m4 7 8 6 8-6" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <svg v-else-if="icon === 'lock'" class="login-field__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <rect x="4" y="10" width="16" height="11" rx="2" />
                <path d="M7.5 10V7a4.5 4.5 0 0 1 9 0v3" stroke-linecap="round" />
            </svg>
            <svg v-else class="login-field__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8" stroke-linecap="round" />
            </svg>

            <PasswordInput
                v-if="type === 'password'"
                :id="id"
                v-model="model"
                class="login-field__input login-field__password"
                :placeholder="placeholder"
                :autocomplete="autocomplete"
                :autofocus="autofocus"
                :required="required"
                :aria-invalid="Boolean(error)"
            />
            <TextInput
                v-else
                :id="id"
                v-model="model"
                class="login-field__input"
                :type="type"
                :placeholder="placeholder"
                :autocomplete="autocomplete"
                :autofocus="autofocus"
                :required="required"
                :maxlength="maxlength"
                :aria-invalid="Boolean(error)"
            />
        </div>
        <p v-if="help" class="login-field__help">{{ help }}</p>
        <InputError class="login-field__error" :message="error" />
    </div>
</template>

<style scoped>
.login-field { min-width: 0; }
.login-field :deep(label) { display: block; margin-bottom: .5rem; color: var(--color-login-text); font-family: var(--font-serif); font-size: 1.25rem; font-weight: 500; }
.login-field__control { position: relative; }
.login-field__icon { position: absolute; z-index: 1; top: 50%; left: 1rem; width: 21px; height: 21px; color: var(--color-login-gold-light); pointer-events: none; transform: translateY(-50%); }
.login-field__control :deep(input) {
    width: 100%;
    min-height: 54px;
    padding: .85rem 3rem .85rem 3.25rem;
    border: 1px solid var(--color-login-gold);
    border-radius: 13px;
    background: color-mix(in srgb, var(--color-login-purple) 38%, var(--color-login-night));
    color: var(--color-login-text);
    font-size: .96rem;
    box-shadow: inset 0 1px 10px color-mix(in srgb, var(--color-login-night) 48%, transparent);
    transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
}
.login-field__control :deep(input::placeholder) { color: var(--color-login-muted); opacity: .9; }
.login-field__control :deep(input:focus-visible) { border-color: var(--color-login-gold-light); outline: 2px solid var(--color-login-gold-light); outline-offset: 2px; box-shadow: 0 0 18px color-mix(in srgb, var(--color-login-gold) 22%, transparent); }
.login-field__password :deep(button) { color: var(--color-login-gold-light); }
.login-field__password :deep(button:focus-visible) { outline: 2px solid var(--color-login-gold-light); outline-offset: 0; }
.login-field__help { margin-top: .4rem; color: var(--color-login-muted); font-size: .85rem; line-height: 1.35; }
.login-field__error { margin-top: .4rem; }
.login-field__error :deep(p) { color: var(--color-login-gold-light); }

@media (max-width: 480px) {
    .login-field__control :deep(input) { min-height: 52px; }
}

@media (min-width: 901px) {
    .login-field :deep(label) { margin-bottom: .25rem; font-size: 1.05rem; }
    .login-field__control :deep(input) { min-height: 44px; padding-block: .5rem; }
    .login-field__help, .login-field__error { margin-top: .25rem; }
}

@media (min-width: 901px) and (max-height: 780px) {
    .login-field__control :deep(input) { min-height: 42px; padding-block: .4rem; }
}

@media (min-width: 901px) and (max-height: 740px) {
    .login-field__control :deep(input) { min-height: 40px; padding-block: .3rem; }
}

@media (prefers-reduced-motion: reduce) {
    .login-field__control :deep(input) { transition: none; }
}
</style>
