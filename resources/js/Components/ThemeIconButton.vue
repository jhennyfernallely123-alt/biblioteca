<script setup>
import { usePage, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import NavIcon from './NavIcon.vue';
import { useI18n } from '@/i18n';

const { t } = useI18n();
const page = usePage();
const theme = computed(() => (page.props.auth?.user?.theme === 'dark' ? 'dark' : 'light'));

function toggle() {
    const next = theme.value === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = next;

    router.patch('/settings/theme', { theme: next }, {
        preserveScroll: true,
        onError: () => {
            document.documentElement.dataset.theme = theme.value;
        },
    });
}
</script>

<template>
    <button type="button" class="flex h-10 w-10 items-center justify-center rounded-full border border-edge text-ink-muted transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none"
        :aria-label="theme === 'dark' ? t('ui.theme_to_light') : t('ui.theme_to_dark')"
        :title="theme === 'dark' ? t('ui.theme_to_light') : t('ui.theme_to_dark')" @click="toggle">
        <NavIcon :name="theme === 'dark' ? 'sun' : 'moon'" :size="18" />
    </button>
</template>
