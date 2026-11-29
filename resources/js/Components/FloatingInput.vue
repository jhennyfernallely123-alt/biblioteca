<script setup>
import { computed, useId } from 'vue';

defineOptions({ inheritAttrs: false });

const model = defineModel({
    type: [String, Number],
    default: '',
});

const props = defineProps({
    label: { type: String, required: true },
    as: { type: String, default: 'input' },
    type: { type: String, default: 'text' },
    placeholder: { type: String, default: '' },
    error: { type: String, default: '' },
    autocomplete: { type: String, default: 'off' },
    maxlength: { type: [String, Number], default: null },
    required: { type: Boolean, default: false },
    number: { type: Boolean, default: false },
    rows: { type: [String, Number], default: 4 },
    min: { type: [String, Number], default: null },
    inputmode: { type: String, default: null },
    disabled: { type: Boolean, default: false },
});

const id = useId();
const filled = computed(() => model.value !== '' && model.value !== null && model.value !== undefined);

function onInput(event) {
    const value = event.target.value;
    model.value = props.number && value !== '' ? Number(value) : value;
}
</script>

<template>
    <div
        class="field-line"
        :class="{
            'field-line--filled': filled || as === 'select',
            'field-line--error': Boolean(error),
        }"
    >
        <select
            v-if="as === 'select'"
            :id="id"
            v-model="model"
            :required="required"
            :disabled="disabled"
            :aria-invalid="Boolean(error)"
            class="field-line__control"
            :class="error ? 'border-danger' : ''"
            v-bind="$attrs"
        >
            <slot />
        </select>
        <textarea
            v-else-if="as === 'textarea'"
            :id="id"
            :value="model"
            :placeholder="placeholder"
            :required="required"
            :rows="rows"
            :maxlength="maxlength"
            :disabled="disabled"
            :aria-invalid="Boolean(error)"
            class="field-line__control resize-y"
            :class="error ? 'border-danger' : ''"
            v-bind="$attrs"
            @input="onInput"
        />
        <input
            v-else
            :id="id"
            :value="model"
            :type="type"
            :placeholder="placeholder"
            :autocomplete="autocomplete"
            :maxlength="maxlength"
            :required="required"
            :min="min"
            :inputmode="inputmode"
            :disabled="disabled"
            :aria-invalid="Boolean(error)"
            class="field-line__control"
            :class="error ? 'border-danger' : ''"
            v-bind="$attrs"
            @input="onInput"
        >
        <label
            :for="id"
            class="field-line__label"
            :class="error ? 'text-danger' : ''"
        >
            {{ label }}
        </label>
        <p v-if="error" class="field-line__error">{{ error }}</p>
    </div>
</template>
