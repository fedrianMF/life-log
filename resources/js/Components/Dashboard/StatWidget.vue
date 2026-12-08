<script setup>
import Icon from '../Icon.vue';

defineProps({
    widget: { type: Object, required: true },
});
</script>

<template>
    <div
        class="card text-white h-100"
        :class="`bg-${widget.color}`"
    >
        <div class="card-body pb-3 d-flex justify-content-between align-items-start gap-2">
            <div>
                <div class="fs-4 fw-semibold">{{ widget.value }}</div>
                <div>{{ widget.label }}</div>
                <div class="small mt-2">{{ widget.change }}</div>
            </div>
            <Icon
                :name="widget.icon"
                :size="28"
            />
        </div>
    </div>
</template>
