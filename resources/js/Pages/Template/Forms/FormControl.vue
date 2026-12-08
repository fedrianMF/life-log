<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Form control" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Form control</h1>
        <p class="text-body-secondary mb-0">CoreUI form reference · Demo only</p>
    </div>
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header"><strong>Form control</strong></div>
                <div class="card-body d-grid gap-3">
                    <div>
                        <label
                            class="form-label"
                            for="demo-email"
                        >
                            Email address
                        </label>
                        <input
                            id="demo-email"
                            class="form-control"
                            type="email"
                            placeholder="name@example.com"
                        />
                    </div>
                    <div>
                        <label
                            class="form-label"
                            for="demo-textarea"
                        >
                            Example textarea
                        </label>
                        <textarea
                            id="demo-textarea"
                            class="form-control"
                            rows="3"
                        ></textarea>
                    </div>
                    <div>
                        <label
                            class="form-label"
                            for="demo-file"
                        >
                            File input
                        </label>
                        <input
                            id="demo-file"
                            class="form-control"
                            type="file"
                        />
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header"><strong>Sizing and states</strong></div>
                <div class="card-body d-grid gap-3">
                    <input
                        class="form-control form-control-lg"
                        type="text"
                        aria-label="Large input"
                        placeholder="Large input"
                    />
                    <input
                        class="form-control"
                        type="text"
                        aria-label="Default input"
                        placeholder="Default input"
                    />
                    <input
                        class="form-control form-control-sm"
                        type="text"
                        aria-label="Small input"
                        placeholder="Small input"
                    />
                    <input
                        class="form-control"
                        type="text"
                        aria-label="Disabled input"
                        placeholder="Disabled input"
                        disabled
                    />
                    <input
                        class="form-control"
                        type="text"
                        aria-label="Read only input"
                        value="Read only value"
                        readonly
                    />
                </div>
            </div>
        </div>
    </div>
</template>
