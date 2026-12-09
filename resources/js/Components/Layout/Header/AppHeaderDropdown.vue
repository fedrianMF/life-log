<script setup>
import { nextTick, onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps({
    panelId: { type: String, required: true },
    label: { type: String, required: true },
    toggleClass: { type: String, default: '' },
    panelClass: { type: String, default: '' },
    panelTag: { type: String, default: 'div', validator: (tag) => ['div', 'ul'].includes(tag) },
    focusFirstItem: { type: Boolean, default: true },
});

const root = ref(null);
const toggle = ref(null);
const panel = ref(null);
const isOpen = ref(false);

function close(restoreFocus = false) {
    if (!isOpen.value) return;

    isOpen.value = false;
    if (restoreFocus) toggle.value?.focus();
}

async function toggleDropdown() {
    if (isOpen.value) {
        close(true);
        return;
    }

    isOpen.value = true;
    await nextTick();
    if (isOpen.value && props.focusFirstItem) {
        panel.value.querySelector('a.dropdown-item, button.dropdown-item')?.focus();
    }
}

function handleOutsideInteraction(event) {
    if (!root.value.contains(event.target)) close();
}

function handleEscape(event) {
    if (!isOpen.value) return;

    event.stopPropagation();
    close(true);
}

onMounted(() => {
    document.addEventListener('click', handleOutsideInteraction);
    document.addEventListener('focusin', handleOutsideInteraction);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleOutsideInteraction);
    document.removeEventListener('focusin', handleOutsideInteraction);
});
</script>

<template>
    <li
        ref="root"
        class="nav-item dropdown app-header-dropdown d-flex align-items-center"
        @keydown.esc="handleEscape"
    >
        <button
            ref="toggle"
            type="button"
            class="btn btn-link nav-link app-tap-target"
            :class="toggleClass"
            :aria-label="label"
            :aria-controls="panelId"
            :aria-expanded="isOpen"
            @click="toggleDropdown"
        >
            <slot name="toggle" />
        </button>
        <component
            :is="panelTag"
            :id="panelId"
            ref="panel"
            class="dropdown-menu dropdown-menu-end"
            :class="[panelClass, { show: isOpen }]"
        >
            <slot :close="close" />
        </component>
    </li>
</template>

<style scoped>
.app-header-dropdown {
    position: relative;
}

.dropdown-menu-end {
    position: absolute;
    inset-block: 100% auto;
    inset-inline: auto 0;
}

.app-theme-menu {
    --cui-dropdown-min-width: 8rem;
}
</style>
