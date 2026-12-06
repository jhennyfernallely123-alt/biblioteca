<script setup>
import { computed, ref, watch } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PasswordInput from '@/Components/PasswordInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SocialLoginButtons from '@/Components/SocialLoginButtons.vue';
import TextInput from '@/Components/TextInput.vue';
import LoginLayout from '@/Layouts/LoginLayout.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
});

const { t } = useI18n();
const page = usePage();
const loginProviders = computed(() => ({ google: Boolean(page.props.socialProviders?.google) }));
const resetRequestStatus = 'password-reset-link-sent';
const showRecoveryNotice = ref(props.status === resetRequestStatus);
const statusMessage = computed(() => props.status && props.status !== resetRequestStatus ? props.status : '');

watch(() => props.status, (status) => {
    showRecoveryNotice.value = status === resetRequestStatus;
});

const dismissRecoveryNotice = () => {
    showRecoveryNotice.value = false;
};

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <LoginLayout :notification="showRecoveryNotice">
        <Head :title="t('ui.login_title')" />

        <div class="login-content" :class="{ 'login-content--notice': showRecoveryNotice }">
            <header class="login-heading">
                <div class="login-heading__ornament" aria-hidden="true">
                    <span />
                    <svg viewBox="0 0 48 36" fill="none">
                        <path d="M24 30C17 24 10 23 3 25V6c9-2 16 0 21 6 5-6 12-8 21-6v19c-7-2-14-1-21 5Zm0-18v18M6 9c7-1 12 1 15 5m21-5c-7-1-12 1-15 5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                    </svg>
                    <span />
                </div>
                <h1>{{ t('ui.login_title') }}</h1>
                <p>{{ t('ui.login_subtitle') }}</p>
            </header>

            <Transition name="login-notice">
                <div v-if="showRecoveryNotice" class="login-status login-status--recovery" role="status" aria-live="polite">
                    <svg class="login-status__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8 12 2.5 2.5L16.5 9" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="login-status__copy">
                        <strong>{{ t('ui.auth_reset_request_title') }}</strong>
                        <p>{{ t('ui.auth_reset_request_message') }}</p>
                    </div>
                    <button
                        type="button"
                        class="login-status__dismiss"
                        :aria-label="t('ui.auth_notification_dismiss')"
                        @click="dismissRecoveryNotice"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>
            </Transition>

            <div v-if="statusMessage" class="login-status" role="status">{{ statusMessage }}</div>

            <form class="login-form" @submit.prevent="submit">
                <div class="login-field">
                    <InputLabel for="email" :value="t('ui.login_email')" />
                    <div class="login-field__control">
                        <svg class="login-field__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <rect x="2.5" y="5" width="19" height="14" rx="2" /><path d="m3.5 6 8.5 7 8.5-7" />
                        </svg>
                        <TextInput
                            id="email"
                            v-model="form.email"
                            type="email"
                            class="login-field__input"
                            :placeholder="t('ui.login_email_placeholder')"
                            :aria-invalid="Boolean(form.errors.email)"
                            autocomplete="username"
                            required
                            autofocus
                        />
                    </div>
                    <InputError class="login-field__error" :message="form.errors.email" />
                </div>

                <div class="login-field">
                    <InputLabel for="password" :value="t('ui.login_password')" />
                    <div class="login-field__control">
                        <svg class="login-field__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <rect x="4" y="10" width="16" height="11" rx="2" /><path d="M7.5 10V7a4.5 4.5 0 0 1 9 0v3" />
                        </svg>
                        <PasswordInput
                            id="password"
                            v-model="form.password"
                            class="login-field__password"
                            :placeholder="t('ui.login_password_placeholder')"
                            :aria-invalid="Boolean(form.errors.password)"
                            required
                            autocomplete="current-password"
                        />
                    </div>
                    <InputError class="login-field__error" :message="form.errors.password" />
                </div>

                <div class="login-options">
                    <label class="login-options__remember">
                        <Checkbox v-model:checked="form.remember" name="remember" />
                        <span>{{ t('ui.login_remember') }}</span>
                    </label>
                    <Link v-if="canResetPassword" href="/forgot-password">{{ t('ui.login_forgot_password') }}</Link>
                </div>

                <PrimaryButton type="submit" class="login-submit" :disabled="form.processing" :aria-busy="form.processing">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 4h7a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-7m-1-4 4-4-4-4m4 4H3" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    {{ form.processing ? t('ui.login_processing') : t('ui.login_enter') }}
                </PrimaryButton>
            </form>

            <div class="login-separator"><span />{{ t('ui.login_continue_with') }}<span /></div>
            <SocialLoginButtons class="login-social" :providers="loginProviders" variant="bookjhestic" />

            <p class="login-register">
                {{ t('ui.login_no_account') }}
                <Link href="/register">{{ t('ui.login_create_account') }}</Link>
            </p>
        </div>
    </LoginLayout>
</template>

<style scoped>
.login-heading { margin-bottom: 1.8rem; text-align: center; }
.login-heading__ornament { display: flex; align-items: center; justify-content: center; gap: 1rem; color: var(--color-login-gold-light); }
.login-heading__ornament span { width: min(25%, 108px); height: 1px; background: linear-gradient(90deg, transparent, var(--color-login-gold)); }
.login-heading__ornament span:last-child { transform: rotate(180deg); }
.login-heading__ornament svg { width: 42px; height: 34px; }
.login-heading h1 { margin-top: .7rem; color: var(--color-login-text); font-family: var(--font-serif); font-size: clamp(2.9rem, 4vw, 4rem); font-weight: 500; line-height: 1; }
.login-heading p { margin-top: .35rem; color: var(--color-login-muted); font-family: var(--font-serif); font-size: clamp(1.3rem, 2vw, 1.7rem); }
.login-status { margin-bottom: 1rem; color: var(--color-login-gold-light); }
.login-form { display: grid; gap: 1.2rem; }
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
.login-field__error { margin-top: .4rem; }
.login-field__error :deep(p) { color: var(--color-login-gold-light); }
.login-options { display: flex; align-items: center; justify-content: space-between; gap: .5rem 1rem; flex-wrap: wrap; margin: .1rem 0; font-family: var(--font-serif); font-size: 1.15rem; }
.login-options__remember { display: inline-flex; align-items: center; gap: .65rem; min-height: 44px; cursor: pointer; }
.login-options__remember :deep(input) { width: 20px; height: 20px; border: 1px solid var(--color-login-gold); border-radius: 4px; background: var(--color-login-deep); color: var(--color-login-gold); cursor: pointer; }
.login-options__remember :deep(input:focus-visible) { outline: 2px solid var(--color-login-gold-light); outline-offset: 3px; }
.login-options a, .login-register a { color: var(--color-login-gold-light); text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 3px; }
.login-options a:hover, .login-register a:hover { color: var(--color-login-text); }
.login-options a:focus-visible, .login-register a:focus-visible { outline: 2px solid var(--color-login-gold-light); outline-offset: 4px; }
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
.login-submit svg { width: 23px; height: 23px; }
.login-submit:hover:not(:disabled) { filter: brightness(1.1); box-shadow: 0 10px 32px color-mix(in srgb, var(--color-login-gold) 37%, transparent); transform: translateY(-1px); }
.login-submit:disabled { cursor: wait; opacity: .68; }
.login-submit:focus-visible { outline: 2px solid var(--color-login-gold-light); outline-offset: 3px; }
.login-separator { display: flex; align-items: center; gap: .9rem; margin: 1.5rem 0 1.1rem; color: var(--color-login-text); font-size: .72rem; letter-spacing: .23em; text-align: center; text-transform: uppercase; white-space: nowrap; }
.login-separator span { flex: 1; height: 1px; background: var(--color-login-gold); opacity: .7; }
.login-social :deep(a), .login-social :deep(button) { min-height: 52px; border: 1px solid var(--color-login-gold); border-radius: 12px; background: color-mix(in srgb, var(--color-login-purple) 38%, var(--color-login-night)); color: var(--color-login-text); font-family: var(--font-serif); font-size: 1.2rem; }
.login-social :deep(button:disabled) { border-color: color-mix(in srgb, var(--color-login-muted) 44%, transparent); color: var(--color-login-muted); opacity: .75; }
.login-social :deep(a:hover) { background: var(--color-login-purple); box-shadow: 0 0 16px color-mix(in srgb, var(--color-login-gold) 24%, transparent); }
.login-social :deep(a:focus-visible) { outline: 2px solid var(--color-login-gold-light); outline-offset: 3px; }
.login-social :deep(button span:last-child) { margin-left: auto; padding: .15rem .4rem; font-family: var(--font-sans); font-size: .55rem; }
.login-register { margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid color-mix(in srgb, var(--color-login-muted) 34%, transparent); color: var(--color-login-text); font-family: var(--font-serif); font-size: 1.2rem; text-align: center; }

@media (max-width: 900px) { .login-heading { margin-bottom: 1.1rem; } .login-heading h1 { font-size: 3rem; } }
@media (max-width: 480px) { .login-heading h1 { font-size: 2.7rem; } .login-form { gap: 1rem; } .login-options { font-size: 1rem; } .login-separator { letter-spacing: .12em; } }
@media (min-width: 901px) {
    .login-heading { margin-bottom: 1.25rem; }
    .login-heading__ornament svg { width: 38px; height: 30px; }
    .login-heading h1 { font-size: clamp(2.7rem, 3vw, 3.35rem); }
    .login-heading p { font-size: 1.35rem; }
    .login-form { gap: .95rem; }
    .login-field :deep(label) { margin-bottom: .35rem; font-size: 1.12rem; }
    .login-field__control :deep(input) { min-height: 50px; }
    .login-options { font-size: 1.05rem; }
    .login-submit { min-height: 52px; font-size: 1.3rem; }
    .login-separator { margin: 1.1rem 0 .8rem; }
    .login-social :deep(a), .login-social :deep(button) { min-height: 48px; font-size: 1.05rem; }
    .login-register { margin-top: 1.1rem; padding-top: 1.1rem; font-size: 1.05rem; }
}
@media (min-width: 901px) and (max-height: 720px) {
    .login-heading { margin-bottom: .9rem; }
    .login-heading h1 { font-size: 2.85rem; }
    .login-heading p { font-size: 1.2rem; }
    .login-form { gap: .75rem; }
    .login-separator { margin: .8rem 0 .65rem; }
    .login-register { margin-top: .8rem; padding-top: .8rem; }
}
.login-status--recovery {
    display: grid;
    grid-template-columns: 22px minmax(0, 1fr) 32px;
    align-items: start;
    gap: .55rem;
    margin-bottom: .8rem;
    padding: .65rem .75rem;
    border: 1px solid color-mix(in srgb, var(--color-login-gold) 72%, var(--color-bosque));
    border-radius: 12px;
    background: linear-gradient(115deg,
        color-mix(in srgb, var(--color-bosque) 52%, var(--color-login-deep)),
        color-mix(in srgb, var(--color-bosque) 32%, var(--color-login-night)));
    color: var(--color-login-text);
    box-shadow: inset 0 0 20px color-mix(in srgb, var(--color-bosque) 20%, transparent);
}
.login-status__icon { width: 21px; height: 21px; margin-top: .1rem; color: var(--color-login-gold-light); }
.login-status__copy { min-width: 0; }
.login-status__copy strong { display: block; color: var(--color-login-gold-light); font-family: var(--font-serif); font-size: 1.1rem; line-height: 1.15; }
.login-status__copy p { margin-top: .2rem; color: var(--color-login-text); font-size: .85rem; line-height: 1.35; }
.login-status__dismiss {
    display: inline-flex;
    width: 32px;
    height: 32px;
    align-items: center;
    justify-content: center;
    border: 1px solid color-mix(in srgb, var(--color-login-gold) 58%, transparent);
    border-radius: 8px;
    background: color-mix(in srgb, var(--color-login-night) 45%, transparent);
    color: var(--color-login-gold-light);
    cursor: pointer;
}
.login-status__dismiss svg { width: 16px; height: 16px; }
.login-status__dismiss:hover { background: color-mix(in srgb, var(--color-login-gold) 16%, transparent); color: var(--color-login-text); }
.login-status__dismiss:focus-visible { outline: 2px solid var(--color-login-gold-light); outline-offset: 2px; }
.login-notice-enter-active, .login-notice-leave-active { transition: opacity .22s ease, transform .22s ease; }
.login-notice-enter-from, .login-notice-leave-to { opacity: 0; transform: translateY(-6px); }

@media (min-width: 901px) {
    .login-content--notice .login-heading { margin-bottom: .6rem; }
    .login-content--notice .login-heading__ornament { gap: .75rem; }
    .login-content--notice .login-heading__ornament svg { width: 34px; height: 28px; }
    .login-content--notice .login-heading h1 { margin-top: .4rem; font-size: 2.2rem; }
    .login-content--notice .login-heading p { margin-top: .2rem; font-size: 1.05rem; }
    .login-content--notice .login-status--recovery { margin-bottom: .6rem; padding-block: .5rem; }
    .login-content--notice .login-form { gap: .65rem; }
    .login-content--notice .login-field :deep(label) { margin-bottom: .25rem; font-size: 1.05rem; }
    .login-content--notice .login-field__control :deep(input) { min-height: 42px; padding-block: .4rem; }
    .login-content--notice .login-options { font-size: 1rem; }
    .login-content--notice .login-options__remember { min-height: 36px; }
    .login-content--notice .login-submit { min-height: 42px; font-size: 1.15rem; }
    .login-content--notice .login-separator { margin: .55rem 0 .35rem; }
    .login-content--notice .login-social :deep(a),
    .login-content--notice .login-social :deep(button) { min-height: 38px; font-size: .95rem; }
    .login-content--notice .login-register { margin-top: .45rem; padding-top: .45rem; font-size: .95rem; }
}

@media (min-width: 901px) and (max-height: 740px) {
    .login-content--notice .login-form { gap: .55rem; }
    .login-content--notice .login-field__control :deep(input) { min-height: 40px; padding-block: .3rem; }
    .login-content--notice .login-separator { margin: .4rem 0 .25rem; }
    .login-content--notice .login-register { margin-top: .35rem; padding-top: .35rem; }
}

@media (prefers-reduced-motion: reduce) {
    .login-notice-enter-active, .login-notice-leave-active { transition: none; }
    .login-submit, .login-field__control :deep(input) { transition: none; }
}
</style>
