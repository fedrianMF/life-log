<script setup>
import EventTimeline from '../../Components/EventTimeline.vue';
import AppHeaderBreadcrumb from '../../Components/Layout/Header/AppHeaderBreadcrumb.vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

defineProps({
    events: { type: Object, required: true },
});
</script>

<template>
    <Head title="Timeline" />

    <Teleport to="#app-header-breadcrumb">
        <AppHeaderBreadcrumb :items="[{ label: 'Home', href: '/' }, { label: 'Timeline' }]" />
    </Teleport>

    <EventTimeline :events="events" />
</template>
