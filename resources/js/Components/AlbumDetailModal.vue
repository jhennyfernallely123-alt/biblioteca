<script setup>
import LibrarySticker from './LibrarySticker.vue';
import CardEmblem from './CardEmblem.vue';
import { useI18n } from '@/i18n';

defineProps({
    show: { type: Boolean, default: false },
    item: { type: Object, default: null },
});

const emit = defineEmits(['close', 'open-card']);

const { t } = useI18n();
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 bg-ink/50 backdrop-blur-sm z-50 flex items-center justify-center p-4"
        @click.self="emit('close')"
    >
        <div class="bg-surface rounded-modal border border-edge shadow-2xl max-w-md w-full p-6 transform animate-popIn">
            <button
                type="button"
                class="absolute top-4 right-4 text-ink-muted hover:text-ink w-10 h-10 rounded-control flex items-center justify-center"
                @click="emit('close')"
            >
                <span class="text-tinta">✕</span>
            </button>

            <div class="text-center pt-2">
                <div class="w-40 h-40 mx-auto mb-4 flex flex-col items-center justify-center gap-1 rounded-xl border border-edge bg-surface/80 p-2">
                    <component
                        v-if="item"
                        :is="item.type === 'sticker' ? LibrarySticker : CardEmblem"
                        :key="item.key"
                        :sticker="item.key"
                        :name="item.emblem ?? 'star'"
                        :size="item.type === 'sticker' ? 112 : 88"
                    />
                </div>

                <span
                    v-if="item"
                    class="inline-block px-3 py-1 text-[10px] font-bold rounded-full mb-2"
                    :class="{
                        'bg-amber-100 text-amber-700': item.rarity === 'epica',
                        'bg-blue-100 text-blue-700': item.rarity === 'rara',
                        'bg-surface text-ink-muted': item.rarity === 'comun',
                    }"
                >
                    {{ t(`ui.album_rarity_${item.rarity}`) }}
                </span>

                <h3 v-if="item" class="font-serif font-bold text-xl text-tinta mb-1">
                    {{ item.name }}
                </h3>
                <p v-if="item" class="text-sm text-ink-muted mb-4 px-2">
                    {{ item.category }}
                </p>

                <button
                    v-if="item && item.type === 'card'"
                    type="button"
                    data-open-card
                    class="mb-3 w-full min-h-11 rounded-control border border-dorado/50 px-3 py-2 text-sm text-tinta hover:bg-pergamino"
                    @click="emit('open-card', item.key)"
                >
                    {{ t('ui.cards_open_letter') }}
                </button>

                <button type="button" v-if="item" class="w-full py-3 bg-accent text-white font-bold rounded-control hover:bg-accent/90 transition" @click="emit('close')">
                    {{ t('ui.album_understood') }}
                </button>
            </div>
        </div>
    </div>
</template>

<style>
.animate-popIn {
    animation: popIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
}
@keyframes popIn {
    0% { transform: scale(0.5); opacity: 0; }
    80% { transform: scale(1.08); }
    100% { transform: scale(1); opacity: 1; }
}
</style>
