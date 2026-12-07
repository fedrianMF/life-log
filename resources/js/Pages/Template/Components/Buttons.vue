<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
const colors = ['primary', 'secondary', 'success', 'danger', 'warning', 'info'];
</script>

<template>
    <Head title="Buttons" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Buttons</h1>
        <p class="text-body-secondary mb-0">CoreUI component reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Button variants</strong></div>
        <div class="card-body d-flex flex-wrap gap-2">
            <button
                v-for="color in colors"
                :key="color"
                type="button"
                class="btn app-tap-target"
                :class="`btn-${color}`"
            >
                {{ color }}
            </button>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Outline buttons</strong></div>
        <div class="card-body d-flex flex-wrap gap-2">
            <button
                v-for="color in colors"
                :key="color"
                type="button"
                class="btn app-tap-target"
                :class="`btn-outline-${color}`"
            >
                {{ color }}
            </button>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Sizes and states</strong></div>
        <div class="card-body d-flex flex-wrap align-items-center gap-2">
            <button
                type="button"
                class="btn btn-primary btn-lg app-tap-target"
            >
                Large
            </button>
            <button
                type="button"
                class="btn btn-primary app-tap-target"
            >
                Default
            </button>
            <button
                type="button"
                class="btn btn-primary btn-sm app-tap-target"
            >
                Small
            </button>
            <button
                type="button"
                class="btn btn-primary app-tap-target"
                disabled
            >
                Disabled
            </button>
        </div>
    </div>
</template>
