<script setup>
import EventForm from '../../Components/EventForm.vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

defineProps({
    selectedTypeSlug: { type: String, default: '' },
});
</script>

<template>
    <Head title="Capture" />

    <EventForm
        :key="selectedTypeSlug"
        :selected-type-slug="selectedTypeSlug"
    />
</template>
