<script setup>
import GuestLayout from '../../../Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: GuestLayout });
</script>

<template>
    <Head title="500 example" />
    <div class="text-center">
        <div class="display-1 fw-semibold text-primary">500</div>
        <h1 class="h3 mb-3">Server error</h1>
        <p class="text-body-secondary">
            This is a static error page example. No server error occurred.
        </p>
        <p class="small text-body-secondary">Demo only</p>
        <Link
            href="/"
            class="btn btn-primary"
        >
            Back to dashboard
        </Link>
    </div>
</template>
