<script setup>
import { computed } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import AuthButton from '@/Components/Auth/AuthButton.vue';
import AuthField from '@/Components/Auth/AuthField.vue';
import AuthFooter from '@/Components/Auth/AuthFooter.vue';
import AuthForm from '@/Components/Auth/AuthForm.vue';
import AuthHeading from '@/Components/Auth/AuthHeading.vue';
import AuthSocial from '@/Components/Auth/AuthSocial.vue';
import LoginLayout from '@/Layouts/LoginLayout.vue';
import { useI18n } from '@/i18n';

const { t } = useI18n();
const page = usePage();
const socialProviders = computed(() => page.props.socialProviders ?? { google: false });

const form = useForm({
    name: '',
    nickname: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <LoginLayout compact>
        <Head :title="t('ui.auth_register_title')" />

        <AuthHeading :title="t('ui.auth_register_title')" :subtitle="t('ui.auth_register_subtitle')" />

        <AuthForm dense @submit="submit">
            <AuthField
                id="name"
                v-model="form.name"
                :label="t('ui.auth_name')"
                :placeholder="t('ui.auth_name_placeholder')"
                icon="user"
                autocomplete="name"
                autofocus
                :error="form.errors.name"
            />
            <AuthField
                id="nickname"
                v-model="form.nickname"
                :label="t('ui.auth_nickname')"
                :placeholder="t('ui.auth_nickname_placeholder_register')"
                :help="t('ui.auth_nickname_help_register')"
                icon="user"
                autocomplete="nickname"
                :maxlength="50"
                :error="form.errors.nickname"
            />
            <AuthField
                id="email"
                v-model="form.email"
                :label="t('ui.auth_email')"
                :placeholder="t('ui.auth_email_placeholder')"
                type="email"
                icon="mail"
                autocomplete="username"
                :error="form.errors.email"
            />
            <AuthField
                id="password"
                v-model="form.password"
                :label="t('ui.auth_password')"
                :placeholder="t('ui.auth_password_placeholder')"
                type="password"
                icon="lock"
                autocomplete="new-password"
                :error="form.errors.password"
            />
            <AuthField
                id="password_confirmation"
                v-model="form.password_confirmation"
                :label="t('ui.auth_password_confirmation')"
                :placeholder="t('ui.auth_password_confirmation_placeholder')"
                type="password"
                icon="lock"
                autocomplete="new-password"
                :error="form.errors.password_confirmation"
            />

            <AuthButton
                :label="t('ui.auth_register_submit')"
                :processing-label="t('ui.auth_register_processing')"
                :processing="form.processing"
            >
                <template #icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="9" cy="8" r="3.5" />
                        <path d="M3 20c0-3.3 2.7-6 6-6 1.5 0 2.9.6 4 1.5M18 14v6m-3-3h6" stroke-linecap="round" />
                    </svg>
                </template>
            </AuthButton>
        </AuthForm>

        <AuthSocial :providers="socialProviders" />

        <AuthFooter>
            {{ t('ui.auth_register_have_account') }}
            <Link href="/login">{{ t('ui.auth_register_sign_in') }}</Link>
        </AuthFooter>
    </LoginLayout>
</template>
