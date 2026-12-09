<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Forms layout" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Forms layout</h1>
        <p class="text-body-secondary mb-0">CoreUI form reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Form layout</strong></div>
        <div class="card-body">
            <form
                class="row g-3"
                @submit.prevent
            >
                <div class="col-md-6">
                    <label
                        class="form-label"
                        for="demo-layout-first"
                    >
                        First name
                    </label>
                    <input
                        id="demo-layout-first"
                        class="form-control"
                        type="text"
                    />
                </div>
                <div class="col-md-6">
                    <label
                        class="form-label"
                        for="demo-layout-last"
                    >
                        Last name
                    </label>
                    <input
                        id="demo-layout-last"
                        class="form-control"
                        type="text"
                    />
                </div>
                <div class="col-md-6">
                    <label
                        class="form-label"
                        for="demo-layout-email"
                    >
                        Email
                    </label>
                    <input
                        id="demo-layout-email"
                        class="form-control"
                        type="email"
                    />
                </div>
                <div class="col-md-6">
                    <label
                        class="form-label"
                        for="demo-layout-city"
                    >
                        City
                    </label>
                    <input
                        id="demo-layout-city"
                        class="form-control"
                        type="text"
                    />
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input
                            id="demo-layout-check"
                            class="form-check-input"
                            type="checkbox"
                        />
                        <label
                            class="form-check-label"
                            for="demo-layout-check"
                        >
                            Check me out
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
