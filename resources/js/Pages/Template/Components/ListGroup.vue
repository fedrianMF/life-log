<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="List group" />
    <div class="mb-4">
        <h1 class="h3 mb-1">List group</h1>
        <p class="text-body-secondary mb-0">CoreUI component reference · Demo only</p>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header"><strong>Basic list</strong></div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">First item</li>
                    <li class="list-group-item">Second item</li>
                    <li
                        class="list-group-item active"
                        aria-current="true"
                    >
                        Active item
                    </li>
                    <li
                        class="list-group-item disabled"
                        aria-disabled="true"
                    >
                        Disabled item
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header"><strong>Flush and numbered</strong></div>
                <ol class="list-group list-group-numbered list-group-flush">
                    <li class="list-group-item">First step</li>
                    <li class="list-group-item">Second step</li>
                    <li class="list-group-item">Third step</li>
                </ol>
            </div>
        </div>
    </div>
</template>
