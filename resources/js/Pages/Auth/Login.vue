<script setup>
import FormField from '../../Components/Auth/FormField.vue';
import SocialLoginButton from '../../Components/Auth/SocialLoginButton.vue';
import GuestLayout from '../../Layouts/GuestLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

defineOptions({ layout: GuestLayout });

const email = ref('');
const password = ref('');
</script>

<template>
    <Head title="Login" />

    <h1 class="h5 text-center">Login to your account</h1>

    <!-- Email and password controls are visual only; Google is the only login method. -->
    <fieldset
        disabled
        class="d-grid gap-3 m-0 p-0 border-0"
    >
        <FormField
            v-model="email"
            label="Email address"
            type="email"
            placeholder="your@email.com"
        />

        <FormField
            v-model="password"
            label="Password"
            type="password"
            placeholder="Your password"
        >
            <template #default>
                <span
                    class="link-primary text-decoration-underline opacity-50"
                    aria-disabled="true"
                >
                    I forgot password
                </span>
            </template>
        </FormField>

        <div class="form-check">
            <input
                id="login-remember"
                class="form-check-input"
                type="checkbox"
            />
            <label
                class="form-check-label"
                for="login-remember"
            >
                Remember me on this device
            </label>
        </div>

        <button
            class="btn btn-primary w-100 app-tap-target"
            type="button"
        >
            Sign in
        </button>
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
            <SocialLoginButton
                provider="google"
                label="Login with Google"
                href="/auth/google/redirect"
            />
        </div>
        <div class="col-6">
            <SocialLoginButton
                provider="apple"
                label="Login with Apple"
            />
        </div>
    </div>

    <Teleport
        defer
        to="#guest-layout-footer"
    >
        <div class="text-center text-body-secondary">
            Need an account?
            <span
                class="link-primary opacity-50"
                aria-disabled="true"
            >
                Sign up
            </span>
        </div>
    </Teleport>
</template>
