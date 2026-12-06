<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthButton from '@/Components/Auth/AuthButton.vue';
import AuthField from '@/Components/Auth/AuthField.vue';
import AuthFooter from '@/Components/Auth/AuthFooter.vue';
import AuthForm from '@/Components/Auth/AuthForm.vue';
import AuthHeading from '@/Components/Auth/AuthHeading.vue';
import AuthStatus from '@/Components/Auth/AuthStatus.vue';
import LoginLayout from '@/Layouts/LoginLayout.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    status: {
        type: String,
        default: '',
    },
});

const { t } = useI18n();
const form = useForm({ email: '' });

const submit = () => {
    form.post('/forgot-password');
};
</script>

<template>
    <LoginLayout>
        <Head :title="t('ui.auth_forgot_title')" />

        <AuthHeading :title="t('ui.auth_forgot_title')" :subtitle="t('ui.auth_forgot_subtitle')" />
        <AuthStatus :message="props.status" />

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

            <AuthButton
                :label="t('ui.auth_forgot_submit')"
                :processing-label="t('ui.auth_forgot_processing')"
                :processing="form.processing"
            >
                <template #icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="m22 2-7 20-4-9-9-4 20-7Z" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M22 2 11 13" stroke-linecap="round" />
                    </svg>
                </template>
            </AuthButton>
        </AuthForm>

        <AuthFooter>
            <Link href="/login">{{ t('ui.auth_forgot_back') }}</Link>
        </AuthFooter>
    </LoginLayout>
</template>
