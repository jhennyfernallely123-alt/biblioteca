<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { computed, ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import NavIcon from '@/Components/NavIcon.vue';
import TextInput from '@/Components/TextInput.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    user: { type: Object, required: true },
    locale: { type: String, default: 'es' },
    languages: { type: Array, default: () => [] },
    curated: { type: Array, default: () => [] },
});

const { t } = useI18n();

const profile = useForm({
    name: props.user.name,
    nickname: props.user.nickname ?? props.user.name,
    email: props.user.email,
});

const password = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const language = ref(props.locale);
const preparing = ref(false);
const progress = ref(0);
const languageError = ref('');
const languageSuccess = ref(false);
const visible = ref({ current: false, new: false, confirmation: false });
const currentPasswordInput = ref(null);
const newPasswordInput = ref(null);

const cardClass = 'rounded-boutique border border-edge/70 bg-surface p-5 shadow-boutique-soft sm:p-6';
const actionButtonClass = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-pill border border-transparent bg-accent px-5 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-200 ease-in-out hover:bg-accent-strong hover:shadow-boutique focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-page disabled:cursor-wait disabled:opacity-60 motion-reduce:transition-none';
const inputClass = 'w-full rounded-boutique border-edge bg-surface-raised px-3.5 py-2.5 text-ink shadow-soft placeholder:text-ink-soft focus:border-accent focus:ring-accent';
const iconClass = 'pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted';

const languageItems = computed(() =>
    props.languages.map((code) => ({
        code,
        badge: code.toUpperCase(),
        label: t(`ui.settings_language_${code}`),
        native: t(`ui.settings_native_${code}`),
    }))
);

function saveProfile() {
    profile.patch('/settings/profile', { preserveScroll: true });
}

function savePassword() {
    password.put('/settings/password', {
        preserveScroll: true,
        onSuccess: () => password.reset(),
        onError: () => {
            if (password.errors.password) {
                password.reset('password', 'password_confirmation');
                newPasswordInput.value?.focus();
            }
            if (password.errors.current_password) {
                password.reset('current_password');
                currentPasswordInput.value?.focus();
            }
        },
    });
}

async function applyLanguage() {
    if (language.value === props.locale) return;

    preparing.value = true;
    progress.value = 0;
    languageError.value = '';
    languageSuccess.value = false;

    try {
        const prepare = await axios.post('/settings/locale/prepare', { locale: language.value });
        const total = prepare.data.missing;
        let keys = prepare.data.keys;

        while (keys.length > 0) {
            const response = await axios.post('/settings/locale/translate', {
                locale: language.value,
                keys,
            });

            if (response.data.failed > 0) {
                throw new Error('translation-failed');
            }

            keys = response.data.keys;
            progress.value = total === 0 ? 100 : Math.round(((total - response.data.remaining) / total) * 100);
        }

        await router.patch('/settings/locale', { locale: language.value }, {
            preserveScroll: true,
            onSuccess: () => {
                languageSuccess.value = true;
            },
        });
    } catch {
        languageError.value = t('ui.language_prepare_failed');
    } finally {
        preparing.value = false;
    }
}

function toggleVisibility(field) {
    visible.value[field] = !visible.value[field];
}
</script>

<template>
    <Head :title="t('ui.settings_title')" />
    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-4xl space-y-5 pb-6">
            <header class="flex flex-col gap-4">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.28em] text-dorado">
                        {{ t('ui.settings_kicker') }}
                    </p>
                    <h1 class="mt-1 font-serif text-3xl text-heading sm:text-4xl">
                        {{ t('ui.settings_title') }}
                    </h1>
                    <p class="mt-1 max-w-2xl text-sm text-ink-muted">
                        {{ t('ui.settings_subtitle') }}
                    </p>
                </div>
            </header>

            <section :class="cardClass">
                <header class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-boutique bg-accent-soft text-accent">
                        <NavIcon name="user" :size="20" />
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-serif text-xl text-heading sm:text-2xl">
                            {{ t('ui.settings_profile_title') }}
                        </h2>
                        <p class="mt-0.5 text-sm text-ink-muted">
                            {{ t('ui.settings_profile_description') }}
                        </p>
                    </div>
                </header>

                <div class="my-5 h-px bg-edge/70"></div>

                <form @submit.prevent="saveProfile">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="min-w-0">
                            <InputLabel for="settings-name" :value="t('ui.name')" />
                            <div class="relative mt-1.5">
                                <NavIcon name="user" :size="17" :class="iconClass" />
                                <TextInput
                                    id="settings-name"
                                    v-model="profile.name"
                                    type="text"
                                    autocomplete="name"
                                    :class="[inputClass, 'pl-10']"
                                />
                            </div>
                            <InputError class="mt-1.5" :message="profile.errors.name" />
                        </div>

                        <div class="min-w-0">
                            <InputLabel for="settings-nickname" :value="t('ui.nickname')" />
                            <div class="relative mt-1.5">
                                <NavIcon name="feather" :size="17" :class="iconClass" />
                                <TextInput
                                    id="settings-nickname"
                                    v-model="profile.nickname"
                                    type="text"
                                    autocomplete="nickname"
                                    maxlength="50"
                                    :class="[inputClass, 'pl-10']"
                                />
                            </div>
                            <InputError class="mt-1.5" :message="profile.errors.nickname" />
                        </div>
                    </div>

                    <div class="mt-4 min-w-0">
                        <InputLabel for="settings-email" :value="t('ui.settings_email')" />
                        <div class="relative mt-1.5">
                            <NavIcon name="mail" :size="17" :class="iconClass" />
                            <TextInput
                                id="settings-email"
                                v-model="profile.email"
                                type="email"
                                autocomplete="email"
                                :class="[inputClass, 'pl-10']"
                            />
                        </div>
                        <InputError class="mt-1.5" :message="profile.errors.email" />
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-end gap-3">
                        <Transition
                            enter-active-class="transition duration-200 ease-out"
                            enter-from-class="opacity-0"
                            leave-active-class="transition duration-150 ease-in"
                            leave-to-class="opacity-0"
                        >
                            <p v-if="profile.recentlySuccessful" class="me-auto text-sm text-success">
                                {{ t('ui.profile_saved') }}
                            </p>
                        </Transition>
                        <button
                            type="submit"
                            :class="actionButtonClass"
                            :disabled="profile.processing"
                            :aria-busy="profile.processing"
                        >
                            <NavIcon name="check" :size="16" />
                            {{ profile.processing ? t('ui.settings_processing') : t('ui.save_profile') }}
                        </button>
                    </div>
                </form>
            </section>

            <section :class="cardClass">
                <header class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-boutique bg-tertiary/10 text-tertiary">
                        <NavIcon name="shield" :size="20" />
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-serif text-xl text-heading sm:text-2xl">
                            {{ t('ui.settings_security_title') }}
                        </h2>
                        <p class="mt-0.5 text-sm text-ink-muted">
                            {{ t('ui.settings_security_description') }}
                        </p>
                    </div>
                </header>

                <div class="my-5 h-px bg-edge/70"></div>

                <form @submit.prevent="savePassword">
                    <div class="space-y-4">
                        <div class="min-w-0">
                            <InputLabel for="settings-current-password" :value="t('ui.current_password')" />
                            <div class="relative mt-1.5">
                                <NavIcon name="lock" :size="17" :class="iconClass" />
                                <TextInput
                                    id="settings-current-password"
                                    ref="currentPasswordInput"
                                    v-model="password.current_password"
                                    :type="visible.current ? 'text' : 'password'"
                                    autocomplete="current-password"
                                    :class="[inputClass, 'pl-10 pr-11']"
                                />
                                <button
                                    type="button"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 rounded-pill p-1.5 text-ink-muted transition-colors duration-200 hover:text-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                    :aria-label="visible.current ? t('ui.settings_hide_password') : t('ui.settings_show_password')"
                                    :aria-pressed="visible.current"
                                    @click="toggleVisibility('current')"
                                >
                                    <NavIcon :name="visible.current ? 'eyeOff' : 'eye'" :size="17" />
                                </button>
                            </div>
                            <InputError class="mt-1.5" :message="password.errors.current_password" />
                        </div>

                        <div class="min-w-0">
                            <InputLabel for="settings-password" :value="t('ui.new_password')" />
                            <div class="relative mt-1.5">
                                <NavIcon name="lock" :size="17" :class="iconClass" />
                                <TextInput
                                    id="settings-password"
                                    ref="newPasswordInput"
                                    v-model="password.password"
                                    :type="visible.new ? 'text' : 'password'"
                                    autocomplete="new-password"
                                    :class="[inputClass, 'pl-10 pr-11']"
                                />
                                <button
                                    type="button"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 rounded-pill p-1.5 text-ink-muted transition-colors duration-200 hover:text-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                    :aria-label="visible.new ? t('ui.settings_hide_password') : t('ui.settings_show_password')"
                                    :aria-pressed="visible.new"
                                    @click="toggleVisibility('new')"
                                >
                                    <NavIcon :name="visible.new ? 'eyeOff' : 'eye'" :size="17" />
                                </button>
                            </div>
                            <InputError class="mt-1.5" :message="password.errors.password" />
                        </div>

                        <div class="min-w-0">
                            <InputLabel for="settings-password-confirmation" :value="t('ui.confirm_password')" />
                            <div class="relative mt-1.5">
                                <NavIcon name="lock" :size="17" :class="iconClass" />
                                <TextInput
                                    id="settings-password-confirmation"
                                    v-model="password.password_confirmation"
                                    :type="visible.confirmation ? 'text' : 'password'"
                                    autocomplete="new-password"
                                    :class="[inputClass, 'pl-10 pr-11']"
                                />
                                <button
                                    type="button"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 rounded-pill p-1.5 text-ink-muted transition-colors duration-200 hover:text-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                    :aria-label="visible.confirmation ? t('ui.settings_hide_password') : t('ui.settings_show_password')"
                                    :aria-pressed="visible.confirmation"
                                    @click="toggleVisibility('confirmation')"
                                >
                                    <NavIcon :name="visible.confirmation ? 'eyeOff' : 'eye'" :size="17" />
                                </button>
                            </div>
                            <InputError class="mt-1.5" :message="password.errors.password_confirmation" />
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-end gap-3">
                        <Transition
                            enter-active-class="transition duration-200 ease-out"
                            enter-from-class="opacity-0"
                            leave-active-class="transition duration-150 ease-in"
                            leave-to-class="opacity-0"
                        >
                            <p v-if="password.recentlySuccessful" class="me-auto text-sm text-success">
                                {{ t('ui.profile_saved') }}
                            </p>
                        </Transition>
                        <button
                            type="submit"
                            :class="actionButtonClass"
                            :disabled="password.processing"
                            :aria-busy="password.processing"
                        >
                            <NavIcon name="key" :size="16" />
                            {{ password.processing ? t('ui.settings_processing') : t('ui.change_password') }}
                        </button>
                    </div>
                </form>
            </section>

            <section :class="cardClass">
                <header class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-boutique bg-salvia/15 text-oliva">
                        <NavIcon name="languages" :size="20" />
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-serif text-xl text-heading sm:text-2xl">
                            {{ t('ui.language_heading') }}
                        </h2>
                        <p class="mt-0.5 text-sm text-ink-muted">
                            {{ t('ui.settings_language_description') }}
                        </p>
                    </div>
                </header>

                <div class="my-5 h-px bg-edge/70"></div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <button
                        v-for="item in languageItems"
                        :key="item.code"
                        type="button"
                        class="flex w-full items-center gap-3 rounded-boutique border p-4 text-start transition duration-200 ease-out motion-reduce:transition-none disabled:cursor-wait disabled:opacity-60"
                        :class="item.code === language
                            ? 'border-dorado bg-accent-soft/50 shadow-soft'
                            : 'border-edge bg-surface-raised hover:border-dorado/60'"
                        :aria-pressed="item.code === language"
                        :disabled="preparing"
                        @click="language = item.code"
                    >
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-edge/70 font-serif text-sm text-dorado">
                            {{ item.badge }}
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-medium text-ink">{{ item.label }}</span>
                            <span class="mt-0.5 block truncate text-xs text-ink-muted">{{ item.native }}</span>
                        </span>
                        <NavIcon
                            v-if="item.code === language"
                            name="check"
                            :size="18"
                            class="shrink-0 text-dorado"
                        />
                    </button>
                </div>

                <p v-if="preparing" class="mt-4 text-sm text-ink-muted">
                    {{ t('ui.language_preparing', { percent: progress }) }}
                </p>
                <p v-if="languageError" class="mt-4 text-sm text-danger">
                    {{ languageError }}
                </p>
                <Transition
                    enter-active-class="transition duration-200 ease-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition duration-150 ease-in"
                    leave-to-class="opacity-0"
                >
                    <p v-if="languageSuccess" class="mt-4 text-sm text-success">
                        {{ t('ui.language_updated') }}
                    </p>
                </Transition>

                <div class="mt-6 flex justify-end">
                    <button
                        type="button"
                        :class="actionButtonClass"
                        :disabled="preparing"
                        :aria-busy="preparing"
                        @click="applyLanguage"
                    >
                        <NavIcon name="languages" :size="16" />
                        {{ preparing ? t('ui.settings_processing') : t('ui.language_apply') }}
                    </button>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
