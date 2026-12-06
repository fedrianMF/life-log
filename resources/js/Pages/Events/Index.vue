<script setup>
import EventTimeline from '../../Components/EventTimeline.vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

defineProps({
    events: { type: Object, required: true },
});
</script>

<template>
    <Head title="Timeline" />

    <EventTimeline :events="events" />
</template>
