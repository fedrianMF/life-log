<script setup>
import GuestLayout from '../../../Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: GuestLayout });
</script>

<template>
    <Head title="Check email" />
    <h1 class="h3 mb-3">Check your inbox</h1>
    <div
        class="alert alert-info"
        role="note"
    >
        Demo only. This page does not submit data.
    </div>
    <!-- Visual reference only: email confirmation is not available. -->
    <fieldset
        disabled
        class="d-grid gap-3 m-0 p-0 border-0"
    >
        <p class="text-body-secondary mb-0">
            A confirmation message would appear in your inbox in a real application.
        </p>
        <button
            type="submit"
            class="btn btn-primary w-100"
        >
            Resend demo email
        </button>
    </fieldset>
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
