<script setup>
defineProps({
    metrics: { type: Array, required: true },
});
</script>

<template>
    <div class="card-footer">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-5 g-4 text-center">
            <div
                v-for="metric in metrics"
                :key="metric.label"
                class="col"
            >
                <div class="text-body-secondary small">{{ metric.label }}</div>
                <div class="fw-semibold">{{ metric.value }}</div>
                <div
                    class="progress progress-thin mt-2"
                    :aria-label="`${metric.label}: ${metric.value}`"
                >
                    <div
                        class="progress-bar"
                        :class="`bg-${metric.color}`"
                        role="progressbar"
                        :style="{ width: `${metric.percent}%` }"
                        :aria-valuenow="metric.percent"
                        aria-valuemin="0"
                        aria-valuemax="100"
                    ></div>
                </div>
            </div>
        </div>
    </div>
</template>
