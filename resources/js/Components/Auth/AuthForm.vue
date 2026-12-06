<script setup>
defineProps({
    dense: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['submit']);
</script>

<template>
    <form class="login-form" :class="{ 'login-form--dense': dense }" @submit.prevent="$emit('submit')">
        <slot />
    </form>
</template>

<style scoped>
.login-form { display: grid; gap: 1.2rem; }
.login-form--dense { gap: .95rem; }

@media (max-width: 480px) {
    .login-form { gap: 1rem; }
    .login-form--dense { gap: .85rem; }
}

@media (min-width: 901px) {
    .login-form { gap: .75rem; }
    .login-form--dense { gap: .65rem; }
}

@media (min-width: 901px) and (max-height: 780px) {
    .login-form { gap: .68rem; }
    .login-form--dense { gap: .6rem; }
}

@media (min-width: 901px) and (max-height: 740px) {
    .login-form { gap: .65rem; }
    .login-form--dense { gap: .55rem; }
}
</style>
