<script setup>
const emit = defineEmits(['close']);
</script>

<template>
    <button
        type="button"
        tabindex="-1"
        class="sidebar-backdrop d-lg-none"
        aria-label="Close navigation"
        @click="emit('close')"
    ></button>
</template>

<style scoped>
.sidebar-backdrop {
    position: fixed;
    inset: 0;
    z-index: 1030;
    background: var(--cui-backdrop-bg);
    border: 0;
    opacity: var(--cui-backdrop-opacity);
}
</style>
