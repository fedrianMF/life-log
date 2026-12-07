<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

defineOptions({ layout: AppLayout });
const open = ref(false);
const trigger = ref(null);
const closeButton = ref(null);

async function showToast() {
    open.value = true;
    await nextTick();
    closeButton.value?.focus();
}

function closeToast() {
    open.value = false;
    trigger.value?.focus();
}
</script>

<template>
    <Head title="Toasts" />
    <h1 class="h3 mb-4">Toasts</h1>
    <div class="card mb-4">
        <div class="card-header">Toast</div>
        <div class="card-body d-grid gap-3 justify-content-start">
            <button
                ref="trigger"
                type="button"
                class="btn btn-primary app-tap-target"
                aria-controls="demo-toast"
                :aria-expanded="open"
                @click="showToast"
            >
                Show demo toast
            </button>
            <div
                v-if="open"
                id="demo-toast"
                class="toast show"
                role="status"
                aria-live="polite"
                @keydown.esc.stop="closeToast"
            >
                <div class="toast-header">
                    <strong class="me-auto">Life Log demo</strong>
                    <small>Just now</small>
                    <button
                        ref="closeButton"
                        type="button"
                        class="btn-close app-tap-target ms-2"
                        aria-label="Close toast"
                        @click="closeToast"
                    ></button>
                </div>
                <div class="toast-body">This is a static notification example.</div>
            </div>
        </div>
    </div>
</template>
