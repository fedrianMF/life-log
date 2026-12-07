<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Checks and radios" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Checks and radios</h1>
        <p class="text-body-secondary mb-0">CoreUI form reference · Demo only</p>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header"><strong>Checkboxes</strong></div>
                <div class="card-body d-grid gap-3">
                    <div class="form-check">
                        <input
                            id="demo-check-one"
                            class="form-check-input"
                            type="checkbox"
                        />
                        <label
                            class="form-check-label"
                            for="demo-check-one"
                        >
                            Default checkbox
                        </label>
                    </div>
                    <div class="form-check">
                        <input
                            id="demo-check-two"
                            class="form-check-input"
                            type="checkbox"
                            checked
                        />
                        <label
                            class="form-check-label"
                            for="demo-check-two"
                        >
                            Checked checkbox
                        </label>
                    </div>
                    <div class="form-check form-switch">
                        <input
                            id="demo-switch"
                            class="form-check-input"
                            type="checkbox"
                            role="switch"
                        />
                        <label
                            class="form-check-label"
                            for="demo-switch"
                        >
                            Switch
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header"><strong>Radios</strong></div>
                <div class="card-body d-grid gap-3">
                    <div class="form-check">
                        <input
                            id="demo-radio-one"
                            class="form-check-input"
                            type="radio"
                            name="demo-radio"
                            checked
                        />
                        <label
                            class="form-check-label"
                            for="demo-radio-one"
                        >
                            First option
                        </label>
                    </div>
                    <div class="form-check">
                        <input
                            id="demo-radio-two"
                            class="form-check-input"
                            type="radio"
                            name="demo-radio"
                        />
                        <label
                            class="form-check-label"
                            for="demo-radio-two"
                        >
                            Second option
                        </label>
                    </div>
                    <div class="form-check">
                        <input
                            id="demo-radio-disabled"
                            class="form-check-input"
                            type="radio"
                            disabled
                        />
                        <label
                            class="form-check-label"
                            for="demo-radio-disabled"
                        >
                            Disabled option
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
