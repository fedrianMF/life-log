<script setup>
import { nextTick, onBeforeUnmount, onMounted, ref } from 'vue';

defineProps({
    panelId: { type: String, required: true },
    label: { type: String, required: true },
    toggleClass: { type: String, default: '' },
    panelClass: { type: String, default: '' },
});

const root = ref(null);
const toggle = ref(null);
const panel = ref(null);
const isOpen = ref(false);

function close(restoreFocus = false) {
    if (!isOpen.value) return;

    isOpen.value = false;
    if (restoreFocus) toggle.value.focus();
}

async function toggleDropdown() {
    if (isOpen.value) {
        close(true);
        return;
    }

    isOpen.value = true;
    await nextTick();
    if (isOpen.value) panel.value.querySelector('.dropdown-item')?.focus();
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
    <div
        ref="root"
        class="nav-item dropdown"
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
        <div
            :id="panelId"
            ref="panel"
            class="dropdown-menu dropdown-menu-end"
            :class="[panelClass, { show: isOpen }]"
        >
            <slot :close="close" />
        </div>
    </div>
</template>

<style scoped>
.app-user-menu {
    width: min(19rem, calc(100vw - 2rem));
}
</style>
