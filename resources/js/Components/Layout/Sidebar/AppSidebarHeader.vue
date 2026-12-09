<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const emit = defineEmits(['close']);
const closeButton = ref(null);

function focusCloseButton() {
    closeButton.value?.focus();
}

defineExpose({ focusCloseButton });
</script>

<template>
    <div class="sidebar-header border-bottom">
        <Link
            href="/events"
            class="sidebar-brand me-auto text-decoration-none"
            aria-label="Life Log"
            @click="emit('close')"
        >
            <span class="sidebar-brand-full fw-semibold fs-4">Life Log</span>
            <span
                class="sidebar-brand-narrow fw-semibold fs-4"
                aria-hidden="true"
            >
                LL
            </span>
        </Link>
        <button
            ref="closeButton"
            type="button"
            class="btn-close btn-close-white d-lg-none app-tap-target"
            aria-label="Close navigation"
            @click="emit('close')"
        ></button>
    </div>
</template>
