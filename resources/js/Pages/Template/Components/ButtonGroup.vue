<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Button group" />
    <div class="mb-4">
        <h1 class="h3 mb-1">Button group</h1>
        <p class="text-body-secondary mb-0">CoreUI component reference · Demo only</p>
    </div>
    <div class="card mb-4">
        <div class="card-header"><strong>Button group</strong></div>
        <div class="card-body d-grid gap-4">
            <div
                class="d-inline-flex gap-2"
                role="group"
                aria-label="Example button group"
            >
                <button
                    type="button"
                    class="btn btn-outline-primary app-tap-target"
                >
                    Left
                </button>
                <button
                    type="button"
                    class="btn btn-outline-primary app-tap-target"
                >
                    Middle
                </button>
                <button
                    type="button"
                    class="btn btn-outline-primary app-tap-target"
                >
                    Right
                </button>
            </div>
            <div
                class="btn-toolbar gap-2"
                role="toolbar"
                aria-label="Example toolbar"
            >
                <div
                    class="d-inline-flex gap-2"
                    role="group"
                    aria-label="First group"
                >
                    <button
                        type="button"
                        class="btn btn-secondary app-tap-target"
                    >
                        1
                    </button>
                    <button
                        type="button"
                        class="btn btn-secondary app-tap-target"
                    >
                        2
                    </button>
                    <button
                        type="button"
                        class="btn btn-secondary app-tap-target"
                    >
                        3
                    </button>
                </div>
                <div
                    class="d-inline-flex gap-2"
                    role="group"
                    aria-label="Second group"
                >
                    <button
                        type="button"
                        class="btn btn-secondary app-tap-target"
                    >
                        4
                    </button>
                    <button
                        type="button"
                        class="btn btn-secondary app-tap-target"
                    >
                        5
                    </button>
                </div>
            </div>
            <div
                class="d-inline-flex flex-column gap-2"
                role="group"
                aria-label="Vertical button group"
            >
                <button
                    type="button"
                    class="btn btn-outline-secondary app-tap-target"
                >
                    Top
                </button>
                <button
                    type="button"
                    class="btn btn-outline-secondary app-tap-target"
                >
                    Middle
                </button>
                <button
                    type="button"
                    class="btn btn-outline-secondary app-tap-target"
                >
                    Bottom
                </button>
            </div>
        </div>
    </div>
</template>
