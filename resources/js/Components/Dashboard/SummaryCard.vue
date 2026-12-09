<script setup>
defineProps({
    summary: { type: Object, required: true },
});
</script>

<template>
    <div
        class="card h-100"
        :style="{ '--cui-card-cap-bg': `var(--cui-${summary.color}-bg-subtle)` }"
    >
        <div class="card-header fw-semibold">{{ summary.label }}</div>
        <div class="card-body">
            <div class="fs-4 fw-semibold">{{ summary.value }}</div>
            <div class="small text-body-secondary">{{ summary.detail }}</div>
        </div>
    </div>
</template>
