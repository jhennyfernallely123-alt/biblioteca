<script setup>
import { computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AuthButton from '@/Components/Auth/AuthButton.vue';
import AuthForm from '@/Components/Auth/AuthForm.vue';
import AuthHeading from '@/Components/Auth/AuthHeading.vue';
import AuthLogout from '@/Components/Auth/AuthLogout.vue';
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
const form = useForm({});

const verificationLinkSent = computed(() => props.status === 'verification-link-sent');
const statusMessage = computed(() => verificationLinkSent.value ? t('ui.auth_verify_sent') : '');

const submit = () => {
    form.post('/email/verification-notification');
};
</script>

<template>
    <LoginLayout>
        <Head :title="t('ui.auth_verify_title')" />

        <AuthHeading :title="t('ui.auth_verify_title')" :subtitle="t('ui.auth_verify_subtitle')" />
        <AuthStatus :message="statusMessage" />

        <AuthForm @submit="submit">
            <AuthButton
                :label="t('ui.auth_verify_submit')"
                :processing-label="t('ui.auth_verify_processing')"
                :processing="form.processing"
            >
                <template #icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="2.5" y="5" width="19" height="14" rx="2" />
                        <path d="m3.5 6 8.5 7 8.5-7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </template>
            </AuthButton>
        </AuthForm>

        <AuthLogout :label="t('ui.auth_verify_logout')" />
    </LoginLayout>
</template>
