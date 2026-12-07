<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { nextTick, onBeforeUnmount, onMounted, ref } from 'vue';

defineOptions({ layout: AppLayout });
const root = ref(null);
const toggle = ref(null);
const menu = ref(null);
const open = ref(false);

function close(restoreFocus = false) {
    open.value = false;
    if (restoreFocus) toggle.value?.focus();
}

async function toggleMenu() {
    if (open.value) return close(true);
    open.value = true;
    await nextTick();
    menu.value?.querySelector('.dropdown-item')?.focus();
}

function handleOutside(event) {
    if (open.value && !root.value?.contains(event.target)) close();
}

onMounted(() => document.addEventListener('click', handleOutside));
onBeforeUnmount(() => document.removeEventListener('click', handleOutside));
</script>

<template>
    <Head title="Dropdowns" />
    <h1 class="h3 mb-4">Dropdowns</h1>
    <div class="card mb-4">
        <div class="card-header">Dropdown</div>
        <div class="card-body">
            <div
                ref="root"
                class="dropdown"
                @keydown.esc.stop="close(true)"
            >
                <button
                    ref="toggle"
                    type="button"
                    class="btn btn-secondary dropdown-toggle app-tap-target"
                    aria-controls="demo-dropdown-menu"
                    :aria-expanded="open"
                    @click="toggleMenu"
                >
                    Open menu
                </button>
                <ul
                    id="demo-dropdown-menu"
                    ref="menu"
                    class="dropdown-menu"
                    :class="{ show: open }"
                    :inert="!open"
                >
                    <li>
                        <button
                            type="button"
                            class="dropdown-item"
                            @click="close(true)"
                        >
                            First action
                        </button>
                    </li>
                    <li>
                        <button
                            type="button"
                            class="dropdown-item"
                            @click="close(true)"
                        >
                            Second action
                        </button>
                    </li>
                    <li><hr class="dropdown-divider" /></li>
                    <li>
                        <button
                            type="button"
                            class="dropdown-item"
                            @click="close(true)"
                        >
                            Another action
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>
