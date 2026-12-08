<script setup>
import AppHeaderAction from './AppHeaderAction.vue';

defineProps({ currentPath: { type: String, required: true } });

const actions = [
    { icon: 'plus', label: 'Capture', href: '/events/create' },
    { icon: 'bell', label: 'Notifications' },
    { icon: 'list', label: 'Tasks' },
    { icon: 'mail', label: 'Messages' },
];
</script>

<template>
    <ul class="header-nav ms-auto gap-2">
        <AppHeaderAction
            v-for="action in actions"
            :key="action.label"
            :icon="action.icon"
            :label="action.label"
            :href="action.href"
            :active="action.href === currentPath"
        />
    </ul>
</template>
