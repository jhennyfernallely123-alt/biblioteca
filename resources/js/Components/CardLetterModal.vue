<script setup>
import { computed } from 'vue';
import Modal from './Modal.vue';
import { useI18n } from '@/i18n';

const props = defineProps({
    show: { type: Boolean, default: false },
    letter: { type: Object, default: null },
    copies: { type: Number, default: 0 },
    duplicate: { type: Boolean, default: false },
    literary: { type: Boolean, default: false },
});

const emit = defineEmits(['close']);

const { t } = useI18n();

const paragraphs = computed(
    () => (props.letter?.card?.letter ?? '')
        .split(/\n{2,}/)
        .map((paragraph) => paragraph.trim())
        .filter(Boolean)
);
</script>

<template>
    <Modal :show="show" max-width="2xl" :panel-class="literary ? 'letter-modal-panel' : ''"
        @close="emit('close')">
        <article v-if="letter" class="card-letter p-5 md:p-8" :class="{ 'card-letter--literary': literary }">
            <header class="mb-6 flex items-start justify-between gap-4">
                <h2 class="font-serif text-lg text-tinta">
                    {{ t('ui.cards_letter_from', { character: letter.card.character }) }}
                </h2>

                <button
                    type="button"
                    data-letter-close
                    class="min-h-11 rounded-control border border-dorado/50 px-3 py-2 text-sm text-tinta hover:bg-pergamino"
                    @click="emit('close')"
                >
                    {{ t('ui.cards_close') }}
                </button>
            </header>

            <div class="card-letter__body px-1 text-base md:px-6"
                :class="{ 'letter-body-scroll': literary }">
                <p
                    v-for="(paragraph, index) in paragraphs"
                    :key="index"
                    :class="{ 'card-letter__dropcap': index === 0 }"
                    class="mb-4"
                >
                    {{ paragraph }}
                </p>
            </div>

            <footer class="mt-6 flex flex-wrap items-center justify-between gap-2 border-t border-dorado/30 pt-4 text-sm text-tinta">
                <span v-if="!duplicate">{{ t('ui.cards_new_card') }}</span>
                <span v-if="copies > 1" class="font-serif text-base text-dorado">
                    {{ t('ui.cards_copies', { count: copies }) }}
                </span>
            </footer>
        </article>
    </Modal>
</template>

<style>
.letter-modal-panel.letter-modal-panel {
    border-radius: 22px;
    border-color: color-mix(in srgb, var(--color-dorado) 50%, transparent);
    background: transparent;
}

.card-letter--literary {
    border-radius: 22px;
}

.card-letter--literary .letter-body-scroll {
    max-height: min(55vh, 30rem);
    overflow-x: hidden;
    overflow-y: auto;
    overflow-wrap: break-word;
    padding-right: 0.4rem;
    scrollbar-color: color-mix(in srgb, var(--color-dorado) 55%, transparent) transparent;
    scrollbar-width: thin;
}
</style>
