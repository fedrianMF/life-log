<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

defineOptions({ layout: AppLayout });
const chips = ref(['Walking', 'Meals', 'Exercise']);
const newChip = ref('');

function addChip() {
    const value = newChip.value.trim();
    if (!value || chips.value.includes(value)) return;
    chips.value.push(value);
    newChip.value = '';
}

function removeChip(chip) {
    chips.value = chips.value.filter((value) => value !== chip);
}
</script>

<template>
    <Head title="Chips" />
    <h1 class="h3 mb-4">Chips</h1>
    <div class="card mb-4">
        <div class="card-header">Chips</div>
        <div class="card-body d-grid gap-3">
            <div class="d-flex flex-wrap gap-2">
                <span
                    v-for="chip in chips"
                    :key="chip"
                    class="chip chip-outline"
                >
                    {{ chip }}
                    <button
                        type="button"
                        class="chip-dismiss app-tap-target"
                        :aria-label="`Remove ${chip}`"
                        @click="removeChip(chip)"
                    >
                        ×
                    </button>
                </span>
            </div>
            <form
                class="d-flex flex-wrap gap-2"
                @submit.prevent="addChip"
            >
                <label
                    class="visually-hidden"
                    for="demo-new-chip"
                >
                    New chip
                </label>
                <input
                    id="demo-new-chip"
                    v-model="newChip"
                    class="form-control flex-grow-1"
                    type="text"
                    placeholder="New chip"
                />
                <button
                    type="submit"
                    class="btn btn-primary app-tap-target"
                >
                    Add chip
                </button>
            </form>
        </div>
    </div>
</template>
