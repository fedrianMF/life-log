<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
const colors = ['primary', 'secondary', 'success', 'danger', 'warning', 'info'];
</script>

<template>
    <Head title="Spinners" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Spinners</h1>
        <p class="text-body-secondary mb-0">CoreUI component reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Border spinners</strong></div>
        <div class="card-body d-flex flex-wrap gap-4">
            <div
                v-for="color in colors"
                :key="color"
                class="spinner-border"
                :class="`text-${color}`"
                role="status"
            >
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Growing spinners</strong></div>
        <div class="card-body d-flex flex-wrap gap-4">
            <div
                v-for="color in colors"
                :key="color"
                class="spinner-grow"
                :class="`text-${color}`"
                role="status"
            >
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>
</template>
