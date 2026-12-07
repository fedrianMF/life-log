<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Range" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Range</h1>
        <p class="text-body-secondary mb-0">CoreUI form reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Range</strong></div>
        <div class="card-body d-grid gap-4">
            <div>
                <label
                    class="form-label"
                    for="demo-range-default"
                >
                    Default range
                </label>
                <input
                    id="demo-range-default"
                    class="form-range"
                    type="range"
                />
            </div>
            <div>
                <label
                    class="form-label"
                    for="demo-range-steps"
                >
                    Range with steps
                </label>
                <input
                    id="demo-range-steps"
                    class="form-range"
                    type="range"
                    min="0"
                    max="5"
                    step="0.5"
                />
            </div>
            <div>
                <label
                    class="form-label"
                    for="demo-range-disabled"
                >
                    Disabled range
                </label>
                <input
                    id="demo-range-disabled"
                    class="form-range"
                    type="range"
                    disabled
                />
            </div>
        </div>
    </div>
</template>
