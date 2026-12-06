<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthButton from '@/Components/Auth/AuthButton.vue';
import AuthField from '@/Components/Auth/AuthField.vue';
import AuthForm from '@/Components/Auth/AuthForm.vue';
import AuthHeading from '@/Components/Auth/AuthHeading.vue';
import LoginLayout from '@/Layouts/LoginLayout.vue';
import { useI18n } from '@/i18n';

const { t } = useI18n();
const form = useForm({ password: '' });

const submit = () => {
    form.post('/confirm-password', {
        onFinish: () => form.reset(),
    });
};
</script>

<template>
    <LoginLayout>
        <Head :title="t('ui.auth_confirm_title')" />

        <AuthHeading :title="t('ui.auth_confirm_title')" :subtitle="t('ui.auth_confirm_subtitle')" />

        <AuthForm @submit="submit">
            <AuthField
                id="password"
                v-model="form.password"
                :label="t('ui.auth_password')"
                :placeholder="t('ui.auth_password_placeholder')"
                type="password"
                icon="lock"
                autocomplete="current-password"
                autofocus
                :error="form.errors.password"
            />

            <AuthButton
                :label="t('ui.auth_confirm_submit')"
                :processing-label="t('ui.auth_confirm_processing')"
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
    </LoginLayout>
</template>
