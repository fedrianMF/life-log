<script setup>
import DeleteEvent from '../../Components/DeleteEvent.vue';
import EventForm from '../../Components/EventForm.vue';
import AppHeaderBreadcrumb from '../../Components/Layout/Header/AppHeaderBreadcrumb.vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

defineProps({
    event: { type: Object, required: true },
});
</script>

<template>
    <Head title="Edit entry" />

    <Teleport to="#app-header-breadcrumb">
        <AppHeaderBreadcrumb
            :items="[
                { label: 'Home', href: '/' },
                { label: 'Timeline', href: '/events' },
                { label: 'Edit entry' },
            ]"
        />
    </Teleport>

    <EventForm
        :key="event.id"
        :event="event"
    >
        <DeleteEvent :event-id="event.id" />
    </EventForm>
</template>
