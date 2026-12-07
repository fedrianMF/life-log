<script setup>
import DeleteEvent from '../../Components/DeleteEvent.vue';
import EventForm from '../../Components/EventForm.vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

defineProps({
    event: { type: Object, required: true },
});
</script>

<template>
    <Head title="Edit entry" />

    <EventForm
        :key="event.id"
        :event="event"
    >
        <DeleteEvent :event-id="event.id" />
    </EventForm>
</template>
