<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Chip input" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Chip input</h1>
        <p class="text-body-secondary mb-0">CoreUI form reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Chip input</strong></div>
        <div class="card-body d-grid gap-3">
            <p class="text-body-secondary mb-0">Static examples of the template chip styles.</p>
            <div>
                <label
                    class="form-label"
                    for="demo-chip-input"
                >
                    Add a tag
                </label>
                <div class="chip-input">
                    <span class="chip">Walking</span>
                    <span class="chip">Meals</span>
                    <span class="chip">Exercise</span>
                    <input
                        id="demo-chip-input"
                        class="chip-input-field"
                        type="text"
                        placeholder="Demo input only"
                        readonly
                    />
                </div>
            </div>
        </div>
    </div>
</template>
