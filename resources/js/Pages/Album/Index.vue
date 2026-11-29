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

const filteredItems = computed(() => {
    if (activeFilter.value === 'all') return props.items;
    return props.items.filter((item) => item.type === activeFilter.value);
});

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
        <header class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-serif text-3xl text-accent">{{ t('ui.album_title') }}</h1>
                <p class="text-sm text-ink-muted">{{ t('ui.album_subtitle') }}</p>
            </div>
        </header>

        <p
            v-if="error"
            class="mb-4 rounded-control border border-danger/40 bg-danger/10 px-3 py-2 text-danger"
            role="alert"
        >
            {{ error }}
        </p>

        <AlbumProgress :progress="progress" />

        <AlbumFilter v-model:active="activeFilter" />

        <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            <AlbumSlot
                v-for="item in filteredItems"
                :key="`${item.type}-${item.key}`"
                :item="item"
                @click="openDetail(item)"
            />
        </div>

        <AlbumDetailModal
            :show="modalItem !== null"
            :item="modalItem"
            @close="modalItem = null"
            @open-card="openCard"
        />

        <CardLetterModal
            :show="letterOpen"
            :letter="letter"
            :copies="letter?.copies ?? 0"
            :duplicate="letter?.duplicate ?? false"
            @close="letterOpen = false"
        />

        <div v-if="props.items.length === 0" class="mt-12 text-center text-ink-muted">
            <p>{{ t('ui.album_empty') }}</p>
        </div>
    </AuthenticatedLayout>
</template>
