<script setup>
import GuestLayout from '../../../Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: GuestLayout });
</script>

<template>
    <Head title="404 example" />
    <div class="text-center">
        <div class="display-1 fw-semibold text-primary">404</div>
        <h1 class="h3 mb-3">Page not found</h1>
        <p class="text-body-secondary">The page you are looking for was not found.</p>
        <p class="small text-body-secondary">Demo only</p>
        <Link
            href="/"
            class="btn btn-primary"
        >
            Back to dashboard
        </Link>
    </div>
</template>
