<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

defineOptions({ layout: AppLayout });
const expanded = ref(false);
</script>

<template>
    <Head title="Collapse" />
    <h1 class="h3 mb-4">Collapse</h1>
    <div class="card mb-4">
        <div class="card-header">Collapse</div>
        <div class="card-body">
            <button
                type="button"
                class="btn btn-primary app-tap-target mb-3"
                :aria-expanded="expanded"
                aria-controls="demo-collapse"
                @click="expanded = !expanded"
                @keydown.esc="expanded = false"
            >
                Toggle content
            </button>
            <div
                id="demo-collapse"
                class="collapse"
                :class="{ show: expanded }"
                v-show="expanded"
            >
                <div class="card card-body">This is a collapsible CoreUI card.</div>
            </div>
        </div>
    </div>
</template>
