<script setup>
import MetricSummary from './MetricSummary.vue';
import { computed, ref } from 'vue';

const props = defineProps({
    activity: { type: Object, required: true },
});
const ranges = ['Day', 'Month', 'Year'];
const selectedRange = ref('Day');
const currentActivity = computed(() => props.activity[selectedRange.value]);
</script>

<template>
    <section
        class="card mb-4"
        aria-labelledby="activity-heading"
    >
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h2
                        id="activity-heading"
                        class="h4 card-title mb-0"
                    >
                        Activity
                    </h2>
                    <div class="small text-body-secondary">{{ currentActivity.period }}</div>
                </div>
                <div
                    class="d-flex gap-2"
                    role="group"
                    aria-label="Activity range"
                >
                    <button
                        v-for="range in ranges"
                        :key="range"
                        type="button"
                        class="btn btn-outline-secondary app-tap-target"
                        :class="{ active: selectedRange === range }"
                        :aria-pressed="selectedRange === range"
                        @click="selectedRange = range"
                    >
                        {{ range }}
                    </button>
                </div>
            </div>
            <ul
                class="list-group list-group-flush"
                aria-live="polite"
            >
                <li
                    v-for="row in currentActivity.rows"
                    :key="row.label"
                    class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 px-0"
                >
                    <div>
                        <strong>{{ row.label }}</strong>
                        <div class="small text-body-secondary">{{ row.detail }}</div>
                    </div>
                    <span class="badge bg-primary">{{ row.count }}</span>
                </li>
            </ul>
        </div>
        <MetricSummary :metrics="currentActivity.metrics" />
    </section>
</template>
