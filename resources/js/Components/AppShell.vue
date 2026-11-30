<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import ArcaneStars from './ArcaneStars.vue';
import FlashToast from './FlashToast.vue';
import LocaleSync from './LocaleSync.vue';
import MagicWelcome from './MagicWelcome.vue';
import NavIcon from './NavIcon.vue';
import SeasonalDecor from './SeasonalDecor.vue';
import SeasonalGarland from './SeasonalGarland.vue';
import SeasonalParticles from './SeasonalParticles.vue';
import BottomNav from './BottomNav.vue';
import ThemeIconButton from './ThemeIconButton.vue';
import ThemeSwitch from './ThemeSwitch.vue';
import ThemeSync from './ThemeSync.vue';
import { resetWelcome, shouldShowWelcome } from './welcomeIntro';
import { useI18n } from '@/i18n';
import { currentSeason } from '@/seasons';

const page = usePage();
const user = computed(() => page.props.auth.user);
const { t } = useI18n();
const showWelcome = ref(shouldShowWelcome());
const season = currentSeason();
const notice = ref(null);
let noticeId = 0;
let noticeTimer = null;

watch(
    () => page.props.flash,
    (flash) => {
        if (!flash?.success) {
            return;
        }

        window.clearTimeout(noticeTimer);
        notice.value = { id: ++noticeId, text: flash.success };
        noticeTimer = window.setTimeout(() => {
            notice.value = null;
        }, 4000);
    },
    { immediate: true, deep: true }
);

onBeforeUnmount(() => {
    window.clearTimeout(noticeTimer);
});

const sidebarCollapsed = ref(false);

if (typeof window !== 'undefined') {
    sidebarCollapsed.value = window.localStorage.getItem('library-sidebar-collapsed') === '1';
}

function toggleSidebar() {
    sidebarCollapsed.value = !sidebarCollapsed.value;

    if (typeof window !== 'undefined') {
        window.localStorage.setItem('library-sidebar-collapsed', sidebarCollapsed.value ? '1' : '0');
    }
}

const navGroups = computed(() => {
    const groups = [
        {
            key: 'library',
            title: t('ui.sidebar_group_library'),
            links: [
                { label: t('ui.nav_library'), href: '/', icon: 'library' },
                { label: t('ui.nav_shelves'), href: '/shelves', icon: 'shelves' },
                { label: t('ui.nav_universes'), href: '/universes', icon: 'universes' },
                { label: t('ui.nav_album'), href: '/album', icon: 'album' },
                { label: t('ui.nav_reviews'), href: '/reviews', icon: 'reviews' },
            ],
        },
        {
            key: 'magic',
            title: t('ui.sidebar_group_magic'),
            links: [
                { label: t('ui.nav_shop'), href: '/shop', icon: 'bag' },
                ...(user.value?.is_master
                    ? [{ label: t('ui.nav_catalog'), href: '/catalog', icon: 'catalog' }]
                    : []),
                { label: t('ui.nav_cards'), href: '/cards', icon: 'vending' },
                { label: t('ui.nav_decorations'), href: '/decorations', icon: 'decorations' },
            ],
        },
    ];

    if (user.value?.is_master) {
        groups.push({
            key: 'admin',
            title: t('ui.sidebar_group_admin'),
            links: [{ label: t('ui.shop_admin'), href: '/shop/admin', icon: 'store' }],
        });
    }

    groups.push({
        key: 'settings',
        title: t('ui.sidebar_group_settings'),
        links: [{ label: t('ui.nav_settings'), href: '/settings', icon: 'settings' }],
    });

    return groups;
});

const isActive = (href) =>
    href === '/' ? page.url === '/' : page.url.startsWith(href);

const mobileNavOpen = ref(false);

function closeMobileNav() {
    mobileNavOpen.value = false;
}

function closeMenuOnOutside(event) {
    if (!event.target.closest?.('[data-sidebar], [data-sidebar-toggle]')) {
        closeMobileNav();
    }
}

function closeMenuOnEscape(event) {
    if (event.key === 'Escape') {
        closeMobileNav();
    }
}

watch(mobileNavOpen, (open) => {
    if (open) {
        window.addEventListener('pointerdown', closeMenuOnOutside);
        window.addEventListener('keydown', closeMenuOnEscape);
        document.body.style.overflow = 'hidden';
    } else {
        window.removeEventListener('pointerdown', closeMenuOnOutside);
        window.removeEventListener('keydown', closeMenuOnEscape);
        document.body.style.overflow = '';
    }
});

watch(
    () => page.url,
    () => {
        closeMobileNav();
    }
);

onBeforeUnmount(() => {
    window.removeEventListener('pointerdown', closeMenuOnOutside);
    window.removeEventListener('keydown', closeMenuOnEscape);
    document.body.style.overflow = '';
});

function logout() {
    router.post('/logout', {}, { onSuccess: resetWelcome });
}
</script>

<template>
    <div class="arcane-sky min-h-screen md:flex" :data-season="season">
        <ThemeSync />
        <ArcaneStars />
        <SeasonalParticles :season="season" />
        <SeasonalDecor :season="season" />
        <LocaleSync />
        <FlashToast v-if="notice" :key="notice.id" :text="notice.text" />
        <MagicWelcome v-if="showWelcome" :nickname="user?.nickname || user?.name || ''" @close="showWelcome = false" />

        <div v-if="mobileNavOpen" class="fixed inset-0 z-40 bg-scrim/45 backdrop-blur-sm md:hidden" @click="closeMobileNav"></div>

        <aside data-sidebar
            class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-e border-edge bg-surface-raised/95 text-ink shadow-modal transition-[transform,width] duration-300 md:sticky md:top-0 md:z-10 md:h-screen md:translate-x-0 md:shadow-none motion-reduce:transition-none"
            :class="[
                mobileNavOpen ? 'translate-x-0' : '-translate-x-full',
                sidebarCollapsed ? 'md:w-20' : 'md:w-64',
            ]">
            <button type="button"
                class="absolute -right-3 top-6 z-20 hidden h-6 w-6 items-center justify-center rounded-full border border-edge bg-surface text-ink-muted shadow-card transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none md:flex"
                :aria-label="sidebarCollapsed ? t('ui.sidebar_expand') : t('ui.sidebar_collapse')"
                :title="sidebarCollapsed ? t('ui.sidebar_expand') : t('ui.sidebar_collapse')"
                @click="toggleSidebar">
                <NavIcon :name="sidebarCollapsed ? 'expand' : 'collapse'" :size="14" />
            </button>

            <div class="flex items-start justify-between gap-2 px-4 pt-4 md:px-3">
                <Link href="/" class="flex min-w-0 items-center gap-3" :class="sidebarCollapsed ? 'md:w-full md:justify-center' : ''">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-accent-soft to-surface text-accent shadow-soft ring-1 ring-dorado/30">
                        <NavIcon name="library" :size="22" />
                    </span>
                    <span v-if="!sidebarCollapsed" class="min-w-0">
                        <span class="block font-serif text-xl leading-tight text-heading">{{ t('ui.login_brand') }}</span>
                        <span class="block truncate text-[10px] uppercase tracking-[0.2em] text-ink-soft">{{ t('ui.sidebar_tagline') }}</span>
                    </span>
                </Link>

                <button type="button"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-edge text-ink-muted transition hover:border-accent hover:text-accent md:hidden"
                    :aria-label="t('ui.sidebar_close')" @click="closeMobileNav">
                    <NavIcon name="close" :size="17" />
                </button>
            </div>

            <nav class="mt-4 flex-1 space-y-4 overflow-y-auto px-3 pb-4">
                <div v-for="group in navGroups" :key="group.key" class="space-y-1">
                    <p v-if="!sidebarCollapsed"
                        class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-soft">
                        {{ group.title }}
                    </p>
                    <Link v-for="link in group.links" :key="link.href" :href="link.href"
                        class="group flex items-center gap-3 rounded-control border-s-2 px-3 py-2.5 text-sm transition duration-200 motion-reduce:transition-none"
                        :class="[
                            isActive(link.href)
                                ? 'border-accent bg-surface text-ink shadow-soft'
                                : 'border-transparent text-ink-muted hover:bg-surface hover:text-ink',
                            sidebarCollapsed ? 'md:justify-center md:px-0' : '',
                        ]"
                        :title="sidebarCollapsed ? link.label : undefined"
                        :aria-current="isActive(link.href) ? 'page' : undefined">
                        <NavIcon :name="link.icon" :size="18" class="shrink-0" />
                        <span v-if="!sidebarCollapsed" class="truncate">{{ link.label }}</span>
                    </Link>
                </div>
            </nav>

            <div class="mt-auto space-y-2 border-t border-edge px-3 py-3">
                <div v-if="!sidebarCollapsed" class="flex justify-center">
                    <ThemeSwitch class="theme-switch--mobile" />
                </div>
                <div v-else class="flex justify-center">
                    <ThemeIconButton />
                </div>

                <button type="button"
                    class="flex w-full items-center justify-center gap-2 rounded-control border border-edge px-3 py-2 text-sm text-ink-muted transition duration-200 hover:border-accent hover:text-accent motion-reduce:transition-none"
                    :class="sidebarCollapsed ? 'md:px-0' : ''" :aria-label="t('ui.logout')" :title="t('ui.logout')"
                    @click="logout">
                    <NavIcon name="logout" :size="17" />
                    <span v-if="!sidebarCollapsed">{{ t('ui.logout') }}</span>
                </button>
            </div>
        </aside>

        <div class="relative z-10 flex-1 pb-20 md:pb-0">
            <header class="relative flex items-center justify-between border-b border-edge bg-surface-raised/95 px-4 py-3 text-ink md:hidden">
                <div class="flex items-center gap-2">
                    <button type="button" data-sidebar-toggle
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-edge text-ink transition hover:border-accent hover:text-accent"
                        :aria-label="t('ui.sidebar_open')" @click="mobileNavOpen = true">
                        <NavIcon name="menu" :size="20" />
                    </button>
                    <div class="min-w-0">
                        <p class="font-serif text-xl leading-tight text-accent">{{ t('ui.login_brand') }}</p>
                        <p class="truncate text-[10px] uppercase tracking-[0.18em] text-ink-soft">{{ t('ui.sidebar_tagline') }}</p>
                    </div>
                </div>

                <SeasonalGarland :season="season" compact class="pointer-events-none absolute inset-x-0 top-full z-10" />
            </header>

            <main class="mx-auto w-full max-w-[1200px] p-4 md:p-6">
                <slot />
            </main>
        </div>

        <BottomNav v-if="!mobileNavOpen" />
    </div>
</template>
