<script setup>
import EventForm from '../../Components/EventForm.vue';
import AppHeaderBreadcrumb from '../../Components/Layout/Header/AppHeaderBreadcrumb.vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

defineProps({
    selectedTypeSlug: { type: String, default: '' },
});
</script>

<template>
    <Head title="Capture" />

    <Teleport to="#app-header-breadcrumb">
        <AppHeaderBreadcrumb
            :items="[
                { label: 'Home', href: '/' },
                { label: 'Timeline', href: '/events' },
                { label: 'Capture' },
            ]"
        />
    </Teleport>

    <EventForm
        :key="selectedTypeSlug"
        :selected-type-slug="selectedTypeSlug"
    />
</template>
