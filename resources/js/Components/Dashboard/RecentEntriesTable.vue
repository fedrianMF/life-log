<script setup>
import Icon from '../Icon.vue';

defineProps({
    entries: { type: Array, required: true },
});
</script>

<template>
    <section
        class="card mb-4"
        aria-labelledby="recent-entries-heading"
    >
        <div
            class="card-header"
            id="recent-entries-heading"
        >
            Recent entries
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table border mb-0 recent-entries-table__table">
                    <thead class="fw-semibold text-nowrap">
                        <tr>
                            <th
                                scope="col"
                                class="bg-body-secondary"
                            >
                                Type
                            </th>
                            <th
                                scope="col"
                                class="bg-body-secondary"
                            >
                                Date
                            </th>
                            <th
                                scope="col"
                                class="bg-body-secondary"
                            >
                                Summary
                            </th>
                            <th
                                scope="col"
                                class="bg-body-secondary"
                            >
                                Duration or amount
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="entry in entries"
                            :key="entry.id"
                        >
                            <th scope="row">
                                <span class="d-inline-flex align-items-center gap-2">
                                    <span class="avatar avatar-md bg-body-secondary">
                                        <Icon
                                            :name="entry.icon"
                                            :size="20"
                                        />
                                    </span>
                                    {{ entry.type }}
                                </span>
                            </th>
                            <td class="text-nowrap">{{ entry.date }}</td>
                            <td>{{ entry.summary }}</td>
                            <td class="text-nowrap">{{ entry.detail }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</template>

<style scoped>
.recent-entries-table__table {
    min-width: 46rem;
}
</style>
