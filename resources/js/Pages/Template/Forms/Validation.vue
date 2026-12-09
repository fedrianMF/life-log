<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Form validation" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Form validation</h1>
        <p class="text-body-secondary mb-0">CoreUI form reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Validation states</strong></div>
        <div class="card-body">
            <form
                class="row g-3"
                @submit.prevent
            >
                <div class="col-md-6">
                    <label
                        class="form-label"
                        for="demo-valid"
                    >
                        Valid field
                    </label>
                    <input
                        id="demo-valid"
                        class="form-control is-valid"
                        type="text"
                        value="Demo value"
                        aria-describedby="demo-valid-feedback"
                    />
                    <div
                        id="demo-valid-feedback"
                        class="valid-feedback"
                    >
                        Looks good.
                    </div>
                </div>
                <div class="col-md-6">
                    <label
                        class="form-label"
                        for="demo-invalid"
                    >
                        Invalid field
                    </label>
                    <input
                        id="demo-invalid"
                        class="form-control is-invalid"
                        type="text"
                        aria-invalid="true"
                        aria-describedby="demo-invalid-feedback"
                    />
                    <div
                        id="demo-invalid-feedback"
                        class="invalid-feedback"
                    >
                        Please provide a value.
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input
                            id="demo-validation-check"
                            class="form-check-input"
                            type="checkbox"
                        />
                        <label
                            class="form-check-label"
                            for="demo-validation-check"
                        >
                            Agree to the example terms
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <button
                        type="submit"
                        class="btn btn-primary app-tap-target"
                    >
                        Demo submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
