<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Pagination" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Pagination</h1>
        <p class="text-body-secondary mb-0">CoreUI component reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Pagination</strong></div>
        <div class="card-body d-grid gap-4">
            <nav aria-label="Pagination example">
                <ul class="pagination">
                    <li class="page-item disabled"><span class="page-link">Previous</span></li>
                    <li
                        class="page-item active"
                        aria-current="page"
                    >
                        <span class="page-link">1</span>
                    </li>
                    <li class="page-item"><span class="page-link">2</span></li>
                    <li class="page-item"><span class="page-link">3</span></li>
                    <li class="page-item disabled"><span class="page-link">Next</span></li>
                </ul>
            </nav>
            <nav aria-label="Small pagination example">
                <ul class="pagination pagination-sm mb-0">
                    <li
                        class="page-item active"
                        aria-current="page"
                    >
                        <span class="page-link">1</span>
                    </li>
                    <li class="page-item"><span class="page-link">2</span></li>
                    <li class="page-item"><span class="page-link">3</span></li>
                </ul>
            </nav>
        </div>
    </div>
</template>
