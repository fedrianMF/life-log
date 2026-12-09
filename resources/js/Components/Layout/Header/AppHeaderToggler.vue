<script setup>
import Icon from '../../Icon.vue';
import { computed, ref } from 'vue';

const props = defineProps({
    navigationExpanded: { type: Boolean, required: true },
    isDesktop: { type: Boolean, required: true },
});
const emit = defineEmits(['toggle-navigation']);
const button = ref(null);
const label = computed(() => {
    if (props.isDesktop) return props.navigationExpanded ? 'Hide sidebar' : 'Show sidebar';
    return props.navigationExpanded ? 'Close navigation' : 'Open navigation';
});

defineExpose({ focus: () => button.value?.focus() });
</script>

<template>
    <button
        ref="button"
        class="header-toggler app-tap-target"
        type="button"
        aria-controls="app-sidebar"
        :aria-expanded="navigationExpanded"
        :aria-label="label"
        @click="emit('toggle-navigation')"
    >
        <Icon
            name="menu"
            class="icon-lg"
        />
    </button>
</template>

<style scoped>
.header-toggler {
    margin-inline-start: calc(-1 * var(--ll-header-toggle-inset));
}
</style>
