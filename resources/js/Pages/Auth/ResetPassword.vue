<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthButton from '@/Components/Auth/AuthButton.vue';
import AuthField from '@/Components/Auth/AuthField.vue';
import AuthFooter from '@/Components/Auth/AuthFooter.vue';
import AuthForm from '@/Components/Auth/AuthForm.vue';
import AuthHeading from '@/Components/Auth/AuthHeading.vue';
import LoginLayout from '@/Layouts/LoginLayout.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const { t } = useI18n();
const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/reset-password', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <LoginLayout>
        <Head :title="t('ui.auth_reset_title')" />

        <AuthHeading :title="t('ui.auth_reset_title')" :subtitle="t('ui.auth_reset_subtitle')" />

        <AuthForm @submit="submit">
            <AuthField
                id="email"
                v-model="form.email"
                :label="t('ui.auth_email')"
                :placeholder="t('ui.auth_email_placeholder')"
                type="email"
                icon="mail"
                autocomplete="username"
                autofocus
                :error="form.errors.email"
            />
            <AuthField
                id="password"
                v-model="form.password"
                :label="t('ui.auth_password')"
                :placeholder="t('ui.auth_reset_password_placeholder')"
                type="password"
                icon="lock"
                autocomplete="new-password"
                :error="form.errors.password"
            />
            <AuthField
                id="password_confirmation"
                v-model="form.password_confirmation"
                :label="t('ui.auth_password_confirmation')"
                :placeholder="t('ui.auth_reset_password_confirmation_placeholder')"
                type="password"
                icon="lock"
                autocomplete="new-password"
                :error="form.errors.password_confirmation"
            />

            <AuthButton
                :label="t('ui.auth_reset_submit')"
                :processing-label="t('ui.auth_reset_processing')"
                :processing="form.processing"
            >
                <template #icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="4" y="10" width="16" height="11" rx="2" />
                        <path d="M7.5 10V7a4.5 4.5 0 0 1 9 0v3" stroke-linecap="round" />
                    </svg>
                </template>
            </AuthButton>
        </AuthForm>

        <AuthFooter>
            <Link href="/login">{{ t('ui.auth_reset_back') }}</Link>
        </AuthFooter>
    </LoginLayout>
</template>
