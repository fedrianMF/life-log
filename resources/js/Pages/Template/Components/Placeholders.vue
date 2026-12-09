<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Placeholders" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Placeholders</h1>
        <p class="text-body-secondary mb-0">CoreUI component reference · Demo only</p>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 card-title">Card title</h2>
                    <p class="card-text">A regular card beside its loading state.</p>
                    <span class="btn btn-primary">Example action</span>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div
                class="card h-100"
                aria-label="Loading example"
            >
                <div class="card-body">
                    <h2 class="card-title placeholder-glow">
                        <span class="placeholder col-6"></span>
                    </h2>
                    <p class="card-text placeholder-glow">
                        <span class="placeholder col-7"></span>
                        <span class="placeholder col-4"></span>
                        <span class="placeholder col-5"></span>
                    </p>
                    <span
                        class="btn btn-primary disabled placeholder col-6"
                        aria-hidden="true"
                    ></span>
                </div>
            </div>
        </div>
    </div>
</template>
