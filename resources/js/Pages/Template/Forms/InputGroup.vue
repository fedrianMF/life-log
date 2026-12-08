<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Input group" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Input group</h1>
        <p class="text-body-secondary mb-0">CoreUI form reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Input group</strong></div>
        <div class="card-body d-grid gap-4">
            <div class="input-group">
                <span
                    class="input-group-text"
                    id="demo-at"
                >
                    @
                </span>
                <input
                    class="form-control"
                    type="text"
                    aria-label="Username"
                    aria-describedby="demo-at"
                    placeholder="Username"
                />
            </div>
            <div class="input-group">
                <input
                    class="form-control"
                    type="text"
                    aria-label="Recipient username"
                    placeholder="Recipient username"
                />
                <span class="input-group-text">@example.com</span>
            </div>
            <div class="input-group">
                <span class="input-group-text">BOB</span>
                <input
                    class="form-control"
                    type="number"
                    aria-label="Amount in bolivianos"
                    placeholder="0.00"
                />
                <span class="input-group-text">.00</span>
            </div>
            <div class="input-group">
                <label
                    class="input-group-text"
                    for="demo-input-group-select"
                >
                    Options
                </label>
                <select
                    id="demo-input-group-select"
                    class="form-select"
                >
                    <option selected>Choose...</option>
                    <option>One</option>
                    <option>Two</option>
                </select>
            </div>
        </div>
    </div>
</template>
