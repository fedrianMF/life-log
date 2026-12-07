<script setup>
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <main class="guest-layout bg-body-tertiary min-vh-100 d-flex flex-row align-items-center py-4">
        <div class="container guest-layout__container">
            <div class="d-flex flex-column gap-4">
                <div class="fw-semibold fs-1 text-body">Life Log</div>

                <div class="card p-4">
                    <div class="card-body d-flex flex-column gap-4">
                        <slot />
                    </div>
                </div>

                <div v-if="page.component === 'Auth/Login'" class="text-center text-body-secondary">
                    Need an account?
                    <span class="link-primary opacity-50" aria-disabled="true">Sign up</span>
                </div>
            </div>
        </div>
    </main>
</template>

<style scoped>
.guest-layout__container {
    max-width: 32rem;
}
</style>
