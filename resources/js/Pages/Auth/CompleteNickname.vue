<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthButton from '@/Components/Auth/AuthButton.vue';
import AuthField from '@/Components/Auth/AuthField.vue';
import AuthForm from '@/Components/Auth/AuthForm.vue';
import AuthHeading from '@/Components/Auth/AuthHeading.vue';
import AuthLogout from '@/Components/Auth/AuthLogout.vue';
import LoginLayout from '@/Layouts/LoginLayout.vue';
import { useI18n } from '@/i18n';

const { t } = useI18n();

const form = useForm({
    nickname: '',
});

const submit = () => {
    form.post('/complete-profile');
};
</script>

<template>
    <LoginLayout>
        <Head :title="t('ui.auth_nickname_title')" />

        <AuthHeading
            :title="t('ui.auth_nickname_title')"
            :subtitle="t('ui.auth_nickname_subtitle')"
            :description="t('ui.auth_nickname_description')"
        />

        <AuthForm @submit="submit">
            <AuthField
                id="nickname"
                v-model="form.nickname"
                :label="t('ui.auth_nickname')"
                :placeholder="t('ui.auth_nickname_placeholder')"
                :help="t('ui.auth_nickname_help')"
                icon="user"
                autocomplete="nickname"
                autofocus
                :maxlength="50"
                :error="form.errors.nickname"
            />

            <AuthButton
                :label="t('ui.auth_nickname_submit')"
                :processing-label="t('ui.auth_nickname_processing')"
                :processing="form.processing"
            >
                <template #icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </template>
            </AuthButton>
        </AuthForm>

        <AuthLogout :label="t('ui.auth_logout')" />
    </LoginLayout>
</template>
