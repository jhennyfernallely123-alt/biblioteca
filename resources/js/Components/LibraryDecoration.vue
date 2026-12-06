<script setup>
import { computed } from 'vue';
import DecorationArt from './DecorationArt.vue';
import { decorationBaseSize } from '@/decorationSizes';
import { useI18n } from '@/i18n';

const props = defineProps({
    decoration: { type: Object, required: true },
    shelfWidth: { type: Number, default: 0 },
    shelfHeight: { type: Number, default: 0 },
    editable: { type: Boolean, default: false },
    selected: { type: Boolean, default: false },
    dragging: { type: Boolean, default: false },
});

const emit = defineEmits(['pointerdown']);
const { t } = useI18n();

const name = computed(() => t(`ui.decoration_${props.decoration.kind}`));

const clampedX = computed(() => {
    const rawX = props.decoration.x ?? 50;

    if (!props.shelfWidth || !props.shelfHeight) {
        return rawX;
    }

    const objectSize = decorationBaseSize(props.decoration.kind)
        * (props.decoration.scale ?? 1)
        * props.shelfHeight;
    const halfPercent = (objectSize / 2 / props.shelfWidth) * 100;

    if (halfPercent >= 50) {
        return 50;
    }

    return Math.min(100 - halfPercent, Math.max(halfPercent, rawX));
});

const style = computed(() => ({
    left: `${clampedX.value}%`,
    zIndex: props.dragging ? 90 : (props.selected ? 80 : 10 + (props.decoration.z_index ?? 0)),
    '--decoration-base': decorationBaseSize(props.decoration.kind),
    '--decoration-scale': props.decoration.scale ?? 1,
}));

function onPointerDown(event) {
    if (!props.editable) {
        return;
    }

    emit('pointerdown', event);
}
</script>

<template>
    <div
        class="library-decoration"
        :class="{
            'library-decoration--editable': editable,
            'library-decoration--selected': selected,
            'library-decoration--dragging': dragging,
        }"
        :style="style"
        :data-decoration-id="decoration.id"
        :role="editable ? 'button' : undefined"
        :tabindex="editable ? 0 : undefined"
        :aria-label="name"
        :title="name"
        @pointerdown="onPointerDown"
    >
        <DecorationArt :kind="decoration.kind" :color="decoration.color" class="library-decoration__image" />
    </div>
</template>
