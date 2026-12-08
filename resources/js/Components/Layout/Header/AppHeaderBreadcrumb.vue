<script setup>
import AppHeaderBreadcrumbContent from './AppHeaderBreadcrumbContent.vue';

defineProps({ items: { type: Array, required: true } });
</script>

<template>
    <div class="container-fluid px-4 header-breadcrumb">
        <AppHeaderBreadcrumbContent :items="items" />
    </div>
</template>

<style scoped>
.header-breadcrumb {
    min-height: 3rem;
    padding-block: var(--ll-space-2);
}
</style>
