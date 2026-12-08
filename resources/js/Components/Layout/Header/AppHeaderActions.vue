<script setup>
import AppHeaderAction from './AppHeaderAction.vue';

defineProps({ currentPath: { type: String, required: true } });
</script>

<template>
    <ul class="header-nav ms-auto">
        <AppHeaderAction
            icon="plus"
            label="Capture"
            href="/events/create"
            :active="currentPath === '/events/create'"
        />
        <AppHeaderAction
            icon="bell"
            label="Notifications"
        />
        <AppHeaderAction
            icon="list"
            label="Tasks"
        />
        <AppHeaderAction
            icon="mail"
            label="Messages"
        />
    </ul>
</template>
