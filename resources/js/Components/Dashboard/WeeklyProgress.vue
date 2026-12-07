<script setup>
defineProps({
    week: { type: Array, required: true },
});
</script>

<template>
    <section
        class="card mb-4"
        aria-labelledby="weekly-progress-heading"
    >
        <div
            class="card-header"
            id="weekly-progress-heading"
        >
            Weekly activity
        </div>
        <div class="card-body">
            <div
                v-for="day in week"
                :key="day.day"
                class="progress-group mb-3"
            >
                <div class="progress-group-header d-flex justify-content-between">
                    <span class="text-body-secondary small">{{ day.day }}</span>
                    <span class="small">{{ day.count }} entries</span>
                </div>
                <div class="progress-group-bars">
                    <div
                        class="progress progress-thin"
                        :aria-label="`${day.day}: ${day.count} entries`"
                    >
                        <div
                            class="progress-bar bg-info"
                            role="progressbar"
                            :style="{ width: `${day.percent}%` }"
                            :aria-valuenow="day.count"
                            aria-valuemin="0"
                            aria-valuemax="8"
                        ></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
