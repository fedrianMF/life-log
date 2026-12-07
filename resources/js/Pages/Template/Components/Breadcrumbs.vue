<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Breadcrumbs" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Breadcrumbs</h1>
        <p class="text-body-secondary mb-0">CoreUI component reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Breadcrumb</strong></div>
        <div class="card-body d-grid gap-4">
            <nav aria-label="Single item breadcrumb">
                <ol class="breadcrumb">
                    <li
                        class="breadcrumb-item active"
                        aria-current="page"
                    >
                        Home
                    </li>
                </ol>
            </nav>
            <nav aria-label="Two item breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <Link
                            href="/"
                            class="app-tap-target"
                        >
                            Home
                        </Link>
                    </li>
                    <li
                        class="breadcrumb-item active"
                        aria-current="page"
                    >
                        Library
                    </li>
                </ol>
            </nav>
            <nav aria-label="Three item breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <Link
                            href="/"
                            class="app-tap-target"
                        >
                            Home
                        </Link>
                    </li>
                    <li class="breadcrumb-item">Library</li>
                    <li
                        class="breadcrumb-item active"
                        aria-current="page"
                    >
                        Data
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</template>
