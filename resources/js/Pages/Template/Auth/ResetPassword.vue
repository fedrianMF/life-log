<script setup>
import GuestLayout from '../../../Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: GuestLayout });
</script>

<template>
    <Head title="Reset password" />
    <h1 class="h3 mb-3">Reset your password</h1>
    <div
        class="alert alert-info"
        role="note"
    >
        Demo only. This page does not submit data.
    </div>
    <!-- Visual reference only: password reset is not available. -->
    <fieldset
        disabled
        class="d-grid gap-3 m-0 p-0 border-0"
    >
        <div>
            <label
                class="form-label"
                for="demo-reset-email"
            >
                Email address
            </label>
            <input
                id="demo-reset-email"
                class="form-control"
                type="email"
                placeholder="demo@example.com"
            />
        </div>
        <button
            type="submit"
            class="btn btn-primary w-100"
        >
            Send reset link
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
