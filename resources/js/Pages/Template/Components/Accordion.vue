<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

defineOptions({ layout: AppLayout });

const sections = [
    { id: 'one', title: 'First item', text: 'Content for the first accordion item.' },
    { id: 'two', title: 'Second item', text: 'Content for the second accordion item.' },
    { id: 'three', title: 'Third item', text: 'Content for the third accordion item.' },
];
const openSection = ref('one');
</script>

<template>
    <Head title="Accordion" />
    <h1 class="h3 mb-4">Accordion</h1>
    <div class="card mb-4">
        <div class="card-header">Accordion</div>
        <div class="card-body">
            <div
                class="accordion"
                @keydown.esc="openSection = null"
            >
                <div
                    v-for="section in sections"
                    :key="section.id"
                    class="accordion-item"
                >
                    <h2 class="accordion-header">
                        <button
                            type="button"
                            class="accordion-button app-tap-target"
                            :class="{ collapsed: openSection !== section.id }"
                            :aria-expanded="openSection === section.id"
                            :aria-controls="`demo-accordion-${section.id}`"
                            @click="openSection = openSection === section.id ? null : section.id"
                        >
                            {{ section.title }}
                        </button>
                    </h2>
                    <div
                        :id="`demo-accordion-${section.id}`"
                        class="accordion-collapse collapse"
                        :class="{ show: openSection === section.id }"
                        v-show="openSection === section.id"
                    >
                        <div class="accordion-body">{{ section.text }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
