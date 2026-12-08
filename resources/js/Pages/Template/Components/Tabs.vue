<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

defineOptions({ layout: AppLayout });

const tabs = [
    { id: 'home', label: 'Home', text: 'Home tab content.' },
    { id: 'profile', label: 'Profile', text: 'Profile tab content.' },
    { id: 'contact', label: 'Contact', text: 'Contact tab content.' },
];
const activeTab = ref('home');
const tabButtons = ref([]);

async function moveTab(direction) {
    const currentIndex = tabs.findIndex((tab) => tab.id === activeTab.value);
    const nextIndex = (currentIndex + direction + tabs.length) % tabs.length;
    activeTab.value = tabs[nextIndex].id;
    await nextTick();
    tabButtons.value[nextIndex]?.focus();
}
</script>

<template>
    <Head title="Tabs" />
    <h1 class="h3 mb-4">Navs and tabs</h1>
    <div class="card mb-4">
        <div class="card-header">Tabs</div>
        <div class="card-body">
            <div
                class="nav nav-tabs"
                role="tablist"
                aria-label="Example tabs"
            >
                <button
                    v-for="tab in tabs"
                    :id="`demo-tab-${tab.id}`"
                    :key="tab.id"
                    :ref="
                        (element) => {
                            if (element) tabButtons[tabs.indexOf(tab)] = element;
                        }
                    "
                    type="button"
                    class="nav-link app-tap-target"
                    :class="{ active: activeTab === tab.id }"
                    role="tab"
                    :aria-selected="activeTab === tab.id"
                    :aria-controls="`demo-panel-${tab.id}`"
                    :tabindex="activeTab === tab.id ? 0 : -1"
                    @click="activeTab = tab.id"
                    @keydown.left.prevent="moveTab(-1)"
                    @keydown.right.prevent="moveTab(1)"
                >
                    {{ tab.label }}
                </button>
            </div>
            <div class="tab-content border border-top-0 rounded-bottom p-4">
                <div
                    v-for="tab in tabs"
                    :id="`demo-panel-${tab.id}`"
                    :key="tab.id"
                    class="tab-pane"
                    :class="{ active: activeTab === tab.id, show: activeTab === tab.id }"
                    role="tabpanel"
                    :aria-labelledby="`demo-tab-${tab.id}`"
                    :tabindex="activeTab === tab.id ? 0 : -1"
                    v-show="activeTab === tab.id"
                >
                    {{ tab.text }}
                </div>
            </div>
        </div>
    </div>
</template>
