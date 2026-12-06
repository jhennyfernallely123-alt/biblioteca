<script setup>
defineProps({
    message: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <div v-if="message" class="login-status" role="status">{{ message }}</div>
</template>

<style scoped>
.login-status { margin-bottom: 1rem; color: var(--color-login-gold-light); }

@media (min-width: 901px) {
    .login-status { margin-bottom: .6rem; }
}
</style>
