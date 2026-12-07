<script setup>
import Icon from '../../Components/Icon.vue';
import GuestLayout from '../../Layouts/GuestLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: GuestLayout });
</script>

<template>
    <Head title="Login" />

    <h1 class="h5 text-center">Login to your account</h1>

    <fieldset disabled class="d-grid gap-3 m-0 p-0 border-0">
        <div>
            <label class="form-label" for="login-email">Email address</label>
            <input
                id="login-email"
                class="form-control"
                type="email"
                placeholder="your@email.com"
                autocomplete="off"
            />
        </div>

        <div>
            <div class="d-flex justify-content-between gap-2">
                <label class="form-label" for="login-password">Password</label>
                <span class="link-primary text-decoration-underline opacity-50" aria-disabled="true"
                    >I forgot password</span
                >
            </div>
            <input
                id="login-password"
                class="form-control"
                type="password"
                placeholder="Your password"
                autocomplete="off"
            />
        </div>

        <div class="form-check">
            <input id="login-remember" class="form-check-input" type="checkbox" />
            <label class="form-check-label" for="login-remember">Remember me on this device</label>
        </div>

        <button class="btn btn-primary w-100 app-tap-target" type="button">Sign in</button>
    </fieldset>

    <div class="position-relative">
        <hr />
        <div
            class="position-absolute top-50 start-50 translate-middle bg-body px-2 text-body-tertiary text-uppercase small"
        >
            or
        </div>
    </div>

    <div class="row g-2">
        <div class="col-6">
            <a
                href="/auth/google/redirect"
                class="btn btn-outline w-100 app-tap-target d-inline-flex align-items-center justify-content-center gap-2"
            >
                <Icon name="google" :size="20" />
                Login with Google
            </a>
        </div>
        <div class="col-6">
            <button type="button" class="btn btn-outline w-100 app-tap-target" disabled>
                <Icon name="apple" :size="20" class="me-1" />
                Login with Apple
            </button>
        </div>
    </div>
</template>
