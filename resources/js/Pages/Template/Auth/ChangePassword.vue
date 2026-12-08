<script setup>
import GuestLayout from '../../../Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: GuestLayout });
</script>

<template>
    <Head title="Change password" />
    <h1 class="h3 mb-3">Choose a new password</h1>
    <div
        class="alert alert-info"
        role="note"
    >
        Demo only. This page does not submit data.
    </div>
    <!-- Visual reference only: changing a password is not available. -->
    <fieldset
        disabled
        class="d-grid gap-3 m-0 p-0 border-0"
    >
        <div>
            <label
                class="form-label"
                for="demo-change-password"
            >
                New password
            </label>
            <input
                id="demo-change-password"
                class="form-control"
                type="password"
                placeholder="New password"
            />
        </div>
        <div>
            <label
                class="form-label"
                for="demo-change-confirm"
            >
                Confirm password
            </label>
            <input
                id="demo-change-confirm"
                class="form-control"
                type="password"
                placeholder="Confirm password"
            />
        </div>
        <button
            type="submit"
            class="btn btn-primary w-100"
        >
            Change password
        </button>
    </fieldset>
    <div class="d-flex flex-wrap gap-3 mt-4">
        <Link
            href="/template/auth/password-changed"
            class="app-tap-target"
        >
            View success example
        </Link>
        <Link
            href="/"
            class="app-tap-target"
        >
            Dashboard
        </Link>
    </div>
</template>
