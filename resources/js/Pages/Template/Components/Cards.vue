<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Cards" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Cards</h1>
        <p class="text-body-secondary mb-0">CoreUI component reference · Demo only</p>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">Featured card</div>
                <div class="card-body">
                    <h2 class="h5 card-title">Card title</h2>
                    <p class="card-text">A basic card with a header, body and footer.</p>
                </div>
                <div class="card-footer text-body-secondary">Card footer</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 border-primary">
                <div class="card-body">
                    <h2 class="h5 card-title text-primary">Outlined card</h2>
                    <p class="card-text">
                        Cards can use the standard CoreUI border and text utilities.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h2 class="h5 card-title">Primary</h2>
                    <p class="card-text mb-0">Color card example.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h2 class="h5 card-title">Info</h2>
                    <p class="card-text mb-0">Color card example.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h2 class="h5 card-title">Success</h2>
                    <p class="card-text mb-0">Color card example.</p>
                </div>
            </div>
        </div>
    </div>
</template>
