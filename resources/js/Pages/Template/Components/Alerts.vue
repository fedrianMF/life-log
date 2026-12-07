<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
const colors = ['primary', 'secondary', 'success', 'danger', 'warning', 'info'];
</script>

<template>
    <Head title="Alerts" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Alerts</h1>
        <p class="text-body-secondary mb-0">CoreUI component reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Alerts</strong></div>
        <div class="card-body">
            <div
                v-for="color in colors"
                :key="color"
                class="alert"
                :class="`alert-${color}`"
                role="note"
            >
                A {{ color }} alert with an example message.
            </div>
            <div
                class="alert alert-success mb-0"
                role="note"
            >
                <h2 class="h5 alert-heading">Well done!</h2>
                <p class="mb-0">This alert has a heading and supporting text.</p>
            </div>
        </div>
    </div>
</template>
