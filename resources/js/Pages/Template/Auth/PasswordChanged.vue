<script setup>
import GuestLayout from '../../../Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: GuestLayout });
</script>

<template>
    <Head title="Password changed" />
    <h1 class="h3 mb-3">Password updated</h1>
    <div
        class="alert alert-info"
        role="note"
    >
        Demo only. This page does not submit data.
    </div>
    <form
        class="d-grid gap-3"
        @submit.prevent
    >
        <p class="text-body-secondary mb-0">
            This is a static success state. No password was changed.
        </p>
    </form>
    <div class="d-flex flex-wrap gap-3 mt-4">
        <Link
            href="/auth/login"
            class="app-tap-target"
        >
            Back to login
        </Link>
        <Link
            href="/"
            class="app-tap-target"
        >
            Dashboard
        </Link>
    </div>
</template>
