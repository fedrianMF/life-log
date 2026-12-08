<script setup>
import Icon from '../../Icon.vue';
import { ref } from 'vue';

defineProps({ navigationExpanded: { type: Boolean, required: true } });
const emit = defineEmits(['toggle-navigation']);
const button = ref(null);

defineExpose({ focus: () => button.value?.focus() });
</script>

<template>
    <button
        ref="button"
        class="header-toggler d-lg-none app-tap-target"
        type="button"
        aria-controls="app-sidebar"
        :aria-expanded="navigationExpanded"
        aria-label="Toggle navigation"
        @click="emit('toggle-navigation')"
    >
        <Icon name="menu" />
    </button>
</template>

<style scoped>
.header-toggler {
    margin-inline-start: calc(-1 * var(--ll-header-toggle-inset));
}
</style>
