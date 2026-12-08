<script setup>
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const props = defineProps({
    eventId: { type: Number, required: true },
});

const form = useForm({});
const isConfirming = ref(false);
const openButton = ref(null);
const cancelButton = ref(null);

async function setConfirmation(isOpen) {
    if (form.processing) return;

    isConfirming.value = isOpen;
    await nextTick();
    (isOpen ? cancelButton : openButton).value?.focus();
}

function deleteEvent() {
    if (form.processing) return;
    form.delete(`/events/${props.eventId}`, { preserveScroll: true });
}
</script>

<template>
    <section
        class="delete-entry card mt-4"
        aria-label="Delete entry"
    >
        <div class="card-body p-3 p-sm-4">
            <button
                v-if="!isConfirming"
                ref="openButton"
                type="button"
                class="btn btn-outline-danger"
                aria-expanded="false"
                aria-controls="delete-confirmation"
                @click="setConfirmation(true)"
            >
                Delete entry
            </button>
            <form
                v-show="isConfirming"
                id="delete-confirmation"
                class="delete-confirmation"
                aria-labelledby="delete-entry-title"
                @submit.prevent="deleteEvent"
                @keydown.esc="setConfirmation(false)"
            >
                <div>
                    <h2
                        id="delete-entry-title"
                        class="h6 mb-1"
                    >
                        Delete this entry?
                    </h2>
                    <p class="small text-body-secondary mb-0">Its photos will also be deleted.</p>
                </div>
                <div class="d-flex gap-2">
                    <button
                        ref="cancelButton"
                        type="button"
                        class="btn btn-light"
                        :disabled="form.processing"
                        @click="setConfirmation(false)"
                    >
                        Keep it
                    </button>
                    <button
                        type="submit"
                        class="btn btn-danger"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Deleting…' : 'Delete entry' }}
                    </button>
                </div>
                <div
                    v-if="form.hasErrors"
                    class="text-danger small w-100"
                    role="alert"
                >
                    <p
                        v-for="(error, field) in form.errors"
                        :key="field"
                        class="mb-0"
                    >
                        {{ error }}
                    </p>
                </div>
                <p
                    v-if="form.recentlySuccessful"
                    class="mb-0"
                    role="status"
                >
                    Entry deleted.
                </p>
            </form>
        </div>
    </section>
</template>

<style scoped>
.delete-confirmation {
    display: flex;
    flex-wrap: wrap;
    gap: var(--ll-space-4);
    align-items: center;
    justify-content: space-between;
}
</style>
