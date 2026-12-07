<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
const colors = ['primary', 'secondary', 'success', 'danger', 'warning', 'info'];
</script>

<template>
    <Head title="Badges" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Badges</h1>
        <p class="text-body-secondary mb-0">CoreUI component reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Badges</strong></div>
        <div class="card-body d-grid gap-4">
            <h2 class="h4">
                Example heading
                <span class="badge bg-primary">New</span>
            </h2>
            <div class="d-flex flex-wrap gap-2">
                <span
                    v-for="color in colors"
                    :key="color"
                    class="badge"
                    :class="`bg-${color}`"
                >
                    {{ color }}
                </span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge rounded-pill bg-primary">Primary pill</span>
                <span class="badge rounded-pill bg-success">Success pill</span>
                <span class="badge rounded-pill bg-danger">Danger pill</span>
            </div>
        </div>
    </div>
</template>
