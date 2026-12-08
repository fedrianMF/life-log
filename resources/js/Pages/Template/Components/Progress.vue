<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
const bars = [
    { label: 'Primary', value: 25, color: 'primary' },
    { label: 'Success', value: 50, color: 'success' },
    { label: 'Warning', value: 75, color: 'warning' },
];
</script>

<template>
    <Head title="Progress" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Progress</h1>
        <p class="text-body-secondary mb-0">CoreUI component reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Progress bars</strong></div>
        <div class="card-body d-grid gap-4">
            <div
                v-for="bar in bars"
                :key="bar.label"
            >
                <div class="d-flex justify-content-between mb-1">
                    <span>{{ bar.label }}</span>
                    <span>{{ bar.value }}%</span>
                </div>
                <div
                    class="progress"
                    :aria-label="bar.label"
                >
                    <div
                        class="progress-bar"
                        :class="`bg-${bar.color}`"
                        role="progressbar"
                        :style="{ width: `${bar.value}%` }"
                        :aria-valuenow="bar.value"
                        aria-valuemin="0"
                        aria-valuemax="100"
                    >
                        {{ bar.value }}%
                    </div>
                </div>
            </div>
            <div
                class="progress-stacked"
                aria-label="Stacked progress example"
            >
                <div
                    class="progress"
                    role="progressbar"
                    aria-label="First section"
                    aria-valuenow="25"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    style="width: 25%"
                >
                    <div class="progress-bar bg-primary"></div>
                </div>
                <div
                    class="progress"
                    role="progressbar"
                    aria-label="Second section"
                    aria-valuenow="35"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    style="width: 35%"
                >
                    <div class="progress-bar bg-success"></div>
                </div>
            </div>
        </div>
    </div>
</template>
