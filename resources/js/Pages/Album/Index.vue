<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref, computed } from 'vue';
import { useI18n } from '@/i18n';
import axios from 'axios';
import AlbumSlot from '@/Components/AlbumSlot.vue';
import AlbumProgress from '@/Components/AlbumProgress.vue';
import AlbumFilter from '@/Components/AlbumFilter.vue';
import AlbumDetailModal from '@/Components/AlbumDetailModal.vue';
import CardLetterModal from '@/Components/CardLetterModal.vue';

const props = defineProps({
    items: { type: Array, required: true },
    progress: { type: Object, required: true },
});

const { t } = useI18n();

const activeFilter = ref('all');
const modalItem = ref(null);
const letter = ref(null);
const letterOpen = ref(false);
const error = ref('');

const cards = computed(() => props.items.filter((item) => item.type === 'card'));
const stickers = computed(() => props.items.filter((item) => item.type === 'sticker'));
const cardsUnlocked = computed(() => cards.value.filter((item) => item.unlocked).length);
const stickersUnlocked = computed(() => stickers.value.filter((item) => item.unlocked).length);
const showCards = computed(() => activeFilter.value !== 'sticker');
const showStickers = computed(() => activeFilter.value !== 'card');

function openDetail(item) {
    modalItem.value = item;
}

async function openCard(key) {
    error.value = '';

    try {
        const { data } = await axios.get(`/cards/${key}`);
        letter.value = data;
        modalItem.value = null;
        letterOpen.value = true;
    } catch {
        error.value = t('ui.cards_letter_error');
    }
}
</script>

<template>
    <Head :title="t('ui.album_title')" />

    <AuthenticatedLayout>
        <div class="mx-auto w-full max-w-5xl space-y-6">
            <header>
                <p class="text-[11px] uppercase tracking-[0.28em] text-dorado">{{ t('ui.album_kicker') }}</p>
                <h1 class="mt-1 font-serif text-3xl text-heading sm:text-4xl">{{ t('ui.album_title') }}</h1>
                <p class="mt-1 text-sm text-ink-muted">{{ t('ui.album_subtitle') }}</p>
            </header>

            <p v-if="error" class="rounded-boutique border border-danger/40 bg-danger/10 px-4 py-3 text-sm text-danger"
                role="alert">
                {{ error }}
            </p>

            <AlbumProgress :progress="progress" />

            <AlbumFilter v-model:active="activeFilter" />

            <Transition name="album-fade" mode="out-in">
                <div :key="activeFilter" class="space-y-8">
                    <section v-if="showCards && cards.length" class="space-y-4">
                        <div class="flex flex-wrap items-end justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent ring-1 ring-dorado/25">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.5" aria-hidden="true">
                                        <rect x="3" y="6" width="18" height="12" rx="2" />
                                        <path d="M3 7l9 6 9-6" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="font-serif text-xl text-heading sm:text-2xl">
                                        {{ t('ui.album_cards_section') }}
                                    </h2>
                                    <p class="text-xs text-ink-muted">{{ t('ui.album_cards_section_help') }}</p>
                                </div>
                            </div>
                            <span
                                class="rounded-pill border border-edge/70 bg-surface/75 px-2.5 py-1 text-[11px] font-medium tabular-nums text-ink-muted">
                                {{ cardsUnlocked }} / {{ cards.length }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                            <AlbumSlot v-for="item in cards" :key="`card-${item.key}`" :item="item"
                                @click="openDetail(item)" />
                        </div>
                    </section>

                    <section v-if="showStickers && stickers.length" class="space-y-4">
                        <div class="flex flex-wrap items-end justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-dorado/15 text-dorado ring-1 ring-dorado/25">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.6" aria-hidden="true">
                                        <path d="M12 3l2 6 6 2-6 2-2 6-2-6-6-2 6-2 2-6Z" stroke-linejoin="round" />
                                        <path d="M19 17l.7 2.3L22 20l-2.3.7L19 23l-.7-2.3L16 20l2.3-.7L19 17Z"
                                            stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="font-serif text-xl text-heading sm:text-2xl">
                                        {{ t('ui.album_stickers_section') }}
                                    </h2>
                                    <p class="text-xs text-ink-muted">{{ t('ui.album_stickers_section_help') }}</p>
                                </div>
                            </div>
                            <span
                                class="rounded-pill border border-edge/70 bg-surface/75 px-2.5 py-1 text-[11px] font-medium tabular-nums text-ink-muted">
                                {{ stickersUnlocked }} / {{ stickers.length }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 md:grid-cols-4 lg:grid-cols-6">
                            <AlbumSlot v-for="item in stickers" :key="`sticker-${item.key}`" :item="item"
                                @click="openDetail(item)" />
                        </div>
                    </section>

                    <div v-if="items.length === 0"
                        class="rounded-boutique border border-dashed border-dorado/30 bg-surface/60 px-4 py-12 text-center">
                        <span
                            class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-crema text-dorado ring-1 ring-dorado/25">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" aria-hidden="true">
                                <path d="M12 3l2 6 6 2-6 2-2 6-2-6-6-2 6-2 2-6Z" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <p class="mt-3 font-serif text-xl text-heading">{{ t('ui.album_empty') }}</p>
                    </div>
                </div>
            </Transition>

            <AlbumDetailModal :show="modalItem !== null" :item="modalItem" @close="modalItem = null"
                @open-card="openCard" />

            <CardLetterModal :show="letterOpen" :letter="letter" :copies="letter?.copies ?? 0"
                :duplicate="letter?.duplicate ?? false" literary @close="letterOpen = false" />
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.album-fade-enter-active,
.album-fade-leave-active {
    transition: opacity 200ms ease, transform 200ms ease;
}

.album-fade-enter-from,
.album-fade-leave-to {
    opacity: 0;
    transform: translateY(6px);
}

@media (prefers-reduced-motion: reduce) {
    .album-fade-enter-active,
    .album-fade-leave-active {
        transition: none;
    }
}
</style>
