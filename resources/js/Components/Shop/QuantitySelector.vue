<script setup>
const props = defineProps({
    modelValue: { type: Number, default: 1 },
    max: { type: Number, default: 99 },
});
const emit = defineEmits(['update:modelValue']);

function change(next) {
    const value = Math.min(props.max, Math.max(1, next));
    emit('update:modelValue', value);
}
</script>

<template>
    <div class="inline-flex items-center gap-1 rounded-pill border border-edge bg-surface-raised p-1">
        <button type="button" data-qty-minus
            class="flex h-8 w-8 items-center justify-center rounded-full text-ink transition duration-200 hover:bg-surface hover:text-accent disabled:cursor-not-allowed disabled:opacity-40 motion-reduce:transition-none"
            :disabled="modelValue <= 1" @click="change(modelValue - 1)">−</button>
        <span class="min-w-6 text-center text-sm font-medium text-ink" data-qty-value>{{ modelValue }}</span>
        <button type="button" data-qty-plus
            class="flex h-8 w-8 items-center justify-center rounded-full text-ink transition duration-200 hover:bg-surface hover:text-accent disabled:cursor-not-allowed disabled:opacity-40 motion-reduce:transition-none"
            :disabled="modelValue >= max" @click="change(modelValue + 1)">+</button>
    </div>
</template>
