<script setup>
import GuestLayout from '../../../Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: GuestLayout });
</script>

<template>
    <Head title="Demo login" />
    <h1 class="h3 mb-3">Sign in to your account</h1>
    <div class="alert alert-info" role="note">Demo only. This page does not submit data.</div>
    <form class="d-grid gap-3" @submit.prevent>
        <div>
            <label class="form-label" for="demo-login-email">Email address</label
            ><input
                id="demo-login-email"
                class="form-control"
                type="email"
                autocomplete="off"
                placeholder="demo@example.com"
            />
        </div>
        <div>
            <label class="form-label" for="demo-login-password">Password</label
            ><input
                id="demo-login-password"
                class="form-control"
                type="password"
                autocomplete="off"
                placeholder="Password"
            />
        </div>
        <div class="form-check">
            <input id="demo-login-remember" class="form-check-input" type="checkbox" /><label
                class="form-check-label"
                for="demo-login-remember"
                >Remember me</label
            >
        </div>
        <button type="submit" class="btn btn-primary w-100">Sign in</button>
    </form>
    <div class="d-flex flex-wrap gap-3 mt-4">
        <Link href="/template/auth/reset-password">Forgot password?</Link
        ><Link href="/template/auth/register">Create account</Link><Link href="/">Dashboard</Link>
    </div>
</template>
