<script setup>
import { useI18n } from '@/i18n';
import ShopIcon from './ShopIcon.vue';

defineProps({ title: { type: String, required: true }, subtitle: { type: String, default: '' } });
const { t } = useI18n();
</script>

<template>
    <section
        class="relative overflow-hidden rounded-boutique border border-dorado/25 bg-gradient-to-br from-accent-soft/80 via-surface to-surface-raised shadow-boutique-soft">
        <div
            class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_15%_10%,color-mix(in_srgb,var(--color-login-gold)_22%,transparent),transparent_46%)]">
        </div>
        <div
            class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-[radial-gradient(circle,color-mix(in_srgb,var(--color-tertiary)_16%,transparent),transparent_68%)]">
        </div>

        <div class="relative grid gap-6 p-6 sm:p-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-center lg:p-10">
            <div class="max-w-xl space-y-3">
                <p class="inline-flex items-center gap-2 text-[11px] uppercase tracking-[0.32em] text-dorado">
                    <span class="h-1 w-1 rounded-full bg-dorado"></span>
                    {{ t('ui.shop_banner_kicker') }}
                </p>
                <h1 class="font-serif text-3xl leading-tight text-heading sm:text-4xl lg:text-[2.7rem]">{{ title }}</h1>
                <p class="font-serif text-lg text-accent sm:text-xl">{{ subtitle }}</p>
                <p class="text-sm leading-relaxed text-ink-muted sm:text-base">{{ t('ui.shop_banner_description') }}</p>
                <a href="#productos"
                    class="mt-2 inline-flex items-center gap-2 rounded-pill bg-accent px-5 py-2.5 text-sm font-medium text-on-accent shadow-glow-accent transition duration-300 hover:bg-accent-strong hover:shadow-boutique motion-reduce:transition-none">
                    {{ t('ui.shop_explore') }}
                    <ShopIcon name="arrow" :size="16" />
                </a>
            </div>

            <div class="relative hidden min-h-[220px] sm:block" aria-hidden="true">
                <div class="absolute left-1/2 top-1/2 h-48 w-64 -translate-x-1/2 -translate-y-1/2">
                    <div class="absolute inset-x-4 bottom-2 h-40 rounded-full bg-[radial-gradient(circle,color-mix(in_srgb,var(--color-login-gold)_28%,transparent),transparent_70%)] blur-md"></div>

                    <div class="absolute bottom-4 left-1/2 h-10 w-56 -translate-x-1/2 rotate-[-4deg] rounded-lg bg-gradient-to-r from-madera to-madera-clara shadow-card">
                        <span class="absolute inset-y-2 left-4 w-0.5 bg-crema/40"></span>
                        <span class="absolute inset-y-2 right-6 w-0.5 bg-crema/30"></span>
                    </div>
                    <div class="absolute bottom-12 left-1/2 h-9 w-48 -translate-x-1/2 rotate-[2deg] rounded-lg bg-gradient-to-r from-tertiary to-tertiary-strong shadow-card">
                        <span class="absolute inset-y-2 left-5 w-0.5 bg-crema/35"></span>
                    </div>
                    <div class="absolute bottom-20 left-1/2 h-8 w-40 -translate-x-1/2 rotate-[-7deg] rounded-lg bg-gradient-to-r from-accent to-accent-strong shadow-card">
                        <span class="absolute inset-y-1.5 left-4 w-0.5 bg-crema/35"></span>
                    </div>

                    <div class="absolute -top-1 left-1/2 h-16 w-3 -translate-x-1/2 rounded-b-md bg-gradient-to-b from-dorado to-laton shadow-soft"></div>

                    <ShopIcon name="sparkle" :size="22" class="absolute left-2 top-6 text-dorado motion-safe:animate-pulse" />
                    <ShopIcon name="sparkle" :size="14" class="absolute right-4 top-0 text-laton motion-safe:animate-pulse" />
                    <ShopIcon name="sparkle" :size="18" class="absolute bottom-0 right-2 text-dorado motion-safe:animate-pulse" />
                </div>
            </div>
        </div>
    </section>
</template>
