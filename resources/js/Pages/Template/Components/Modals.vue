<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

defineOptions({ layout: AppLayout });
const open = ref(false);
const openButton = ref(null);
const closeButton = ref(null);
const confirmButton = ref(null);

async function showModal() {
    open.value = true;
    await nextTick();
    closeButton.value?.focus();
}

async function closeModal() {
    open.value = false;
    await nextTick();
    openButton.value?.focus();
}

function handleTab(event) {
    if (event.shiftKey && document.activeElement === closeButton.value) {
        event.preventDefault();
        confirmButton.value?.focus();
    } else if (!event.shiftKey && document.activeElement === confirmButton.value) {
        event.preventDefault();
        closeButton.value?.focus();
    }
}
</script>

<template>
    <Head title="Modals" />
    <h1 class="h3 mb-4">Modals</h1>
    <div class="card mb-4">
        <div class="card-header">Modal</div>
        <div class="card-body">
            <button
                ref="openButton"
                type="button"
                class="btn btn-primary app-tap-target"
                aria-controls="demo-modal"
                :aria-expanded="open"
                @click="showModal"
            >
                Launch demo modal
            </button>
        </div>
    </div>
    <div
        v-if="open"
        id="demo-modal"
        class="modal fade show d-block"
        role="dialog"
        aria-modal="true"
        aria-labelledby="demo-modal-title"
        @keydown.esc.stop="closeModal"
        @keydown.tab="handleTab"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2
                        id="demo-modal-title"
                        class="modal-title h5"
                    >
                        Demo modal
                    </h2>
                    <button
                        ref="closeButton"
                        type="button"
                        class="btn-close app-tap-target"
                        aria-label="Close dialog"
                        @click="closeModal"
                    ></button>
                </div>
                <div class="modal-body">This modal is a static reference. No data is saved.</div>
                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-secondary app-tap-target"
                        @click="closeModal"
                    >
                        Close
                    </button>
                    <button
                        ref="confirmButton"
                        type="button"
                        class="btn btn-primary app-tap-target"
                        @click="closeModal"
                    >
                        Done
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div
        v-if="open"
        class="modal-backdrop fade show"
    ></div>
</template>
