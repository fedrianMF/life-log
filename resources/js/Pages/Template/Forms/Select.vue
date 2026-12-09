<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Select" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Select</h1>
        <p class="text-body-secondary mb-0">CoreUI form reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Select</strong></div>
        <div class="card-body d-grid gap-4">
            <div>
                <label
                    class="form-label"
                    for="demo-select"
                >
                    Default select
                </label>
                <select
                    id="demo-select"
                    class="form-select"
                >
                    <option selected>Choose an option</option>
                    <option>First option</option>
                    <option>Second option</option>
                </select>
            </div>
            <div>
                <label
                    class="form-label"
                    for="demo-select-large"
                >
                    Large select
                </label>
                <select
                    id="demo-select-large"
                    class="form-select form-select-lg"
                >
                    <option selected>Choose an option</option>
                    <option>First option</option>
                </select>
            </div>
            <div>
                <label
                    class="form-label"
                    for="demo-select-multiple"
                >
                    Multiple select
                </label>
                <select
                    id="demo-select-multiple"
                    class="form-select"
                    multiple
                    size="3"
                >
                    <option>First option</option>
                    <option>Second option</option>
                    <option>Third option</option>
                </select>
            </div>
            <div>
                <label
                    class="form-label"
                    for="demo-select-disabled"
                >
                    Disabled select
                </label>
                <select
                    id="demo-select-disabled"
                    class="form-select"
                    disabled
                >
                    <option>Unavailable</option>
                </select>
            </div>
        </div>
    </div>
</template>
