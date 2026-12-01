<script setup>
const model = defineModel({ type: [String, Number], default: '' });

const props = defineProps({
    label: { type: String, required: true },
    error: { type: String, default: '' },
    as: { type: String, default: 'input' },
    type: { type: String, default: 'text' },
    rows: { type: [String, Number], default: 4 },
    number: { type: Boolean, default: false },
    min: { type: [String, Number], default: null },
    inputmode: { type: String, default: null },
    placeholder: { type: String, default: '' },
});

const controlClass =
    'w-full rounded-xl border bg-surface-raised px-3.5 py-2.5 text-sm text-ink shadow-soft transition duration-200 placeholder:text-ink-soft focus:outline-none focus:ring-2 focus:ring-accent/20 motion-reduce:transition-none';

function onInput(event) {
    const value = event.target.value;
    model.value = props.number && value !== '' ? Number(value) : value;
}
</script>

<template>
    <label class="block space-y-1.5">
        <span class="block text-xs font-medium text-ink-muted">{{ label }}</span>

        <select v-if="as === 'select'" v-model="model" :class="[controlClass, error ? 'border-danger' : 'border-edge focus:border-accent']">
            <slot />
        </select>

        <textarea v-else-if="as === 'textarea'" :value="model" :placeholder="placeholder" :rows="rows"
            :class="[controlClass, 'resize-y', error ? 'border-danger' : 'border-edge focus:border-accent']"
            @input="onInput" />

        <input v-else :type="type" :value="model" :placeholder="placeholder" :min="min" :inputmode="inputmode"
            :class="[controlClass, error ? 'border-danger' : 'border-edge focus:border-accent']"
            @input="onInput">

        <p v-if="error" class="text-xs text-danger">{{ error }}</p>
    </label>
</template>
