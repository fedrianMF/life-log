<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Floating labels" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Floating labels</h1>
        <p class="text-body-secondary mb-0">CoreUI form reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Floating labels</strong></div>
        <div class="card-body d-grid gap-4">
            <div class="form-floating">
                <input
                    id="demo-floating-email"
                    class="form-control"
                    type="email"
                    placeholder="name@example.com"
                />
                <label for="demo-floating-email">Email address</label>
            </div>
            <div class="form-floating">
                <input
                    id="demo-floating-password"
                    class="form-control"
                    type="password"
                    placeholder="Password"
                />
                <label for="demo-floating-password">Password</label>
            </div>
            <div class="form-floating">
                <select
                    id="demo-floating-select"
                    class="form-select"
                >
                    <option selected>Choose an option</option>
                    <option>First</option>
                </select>
                <label for="demo-floating-select">Select option</label>
            </div>
            <div class="form-floating">
                <textarea
                    id="demo-floating-textarea"
                    class="form-control"
                    placeholder="Leave a comment"
                ></textarea>
                <label for="demo-floating-textarea">Comments</label>
            </div>
        </div>
    </div>
</template>
