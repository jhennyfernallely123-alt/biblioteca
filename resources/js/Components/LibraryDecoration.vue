<script setup>
import { computed, ref } from 'vue';
import DecorationArt from './DecorationArt.vue';
import { decorationBaseSize } from '@/decorationSizes';
import { useI18n } from '@/i18n';

const props = defineProps({
    decoration: { type: Object, required: true },
    itemKey: { type: String, default: null },
    editable: { type: Boolean, default: false },
    selected: { type: Boolean, default: false },
    dragging: { type: Boolean, default: false },
    dropPosition: { type: String, default: null },
});

const emit = defineEmits(['pointerdown']);
const { t } = useI18n();
const imageAspect = ref(1);

const name = computed(() => t(`ui.decoration_${props.decoration.kind}`));

const style = computed(() => ({
    height: `${Math.round(decorationBaseSize(props.decoration.kind) * (props.decoration.scale ?? 1) * 100)}%`,
    aspectRatio: String(imageAspect.value),
    zIndex: props.dragging ? 90 : (props.selected ? 80 : 10 + (props.decoration.z_index ?? 0)),
}));

function onImageLoad(event) {
    const image = event.target;

    if (image?.naturalWidth && image?.naturalHeight) {
        imageAspect.value = image.naturalWidth / image.naturalHeight;
    }
}

function onPointerDown(event) {
    if (!props.editable) {
        return;
    }

    emit('pointerdown', event);
}
</script>

<template>
    <div
        class="library-decoration library-decoration--inline"
        :class="{
            'library-decoration--editable': editable,
            'library-decoration--selected': selected,
            'library-decoration--dragging': dragging,
            'book-drop-before': dropPosition === 'before',
            'book-drop-after': dropPosition === 'after',
        }"
        :style="style"
        :data-decoration-id="decoration.id"
        :data-item-key="itemKey ?? `d${decoration.id}`"
        :role="editable ? 'button' : undefined"
        :tabindex="editable ? 0 : undefined"
        :aria-label="name"
        :title="name"
        @pointerdown="onPointerDown"
    >
        <DecorationArt :kind="decoration.kind" :color="decoration.color" class="library-decoration__image" @load="onImageLoad" />
    </div>
</template>
