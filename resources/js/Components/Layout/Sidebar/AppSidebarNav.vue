<script setup>
import AppSidebarNavGroup from './AppSidebarNavGroup.vue';
import AppSidebarNavLink from './AppSidebarNavLink.vue';
import AppSidebarNavTitle from './AppSidebarNavTitle.vue';

defineProps({
    entries: { type: Array, required: true },
    currentPath: { type: String, required: true },
});
const emit = defineEmits(['close']);
</script>

<template>
    <nav
        class="sidebar-nav"
        aria-label="Primary navigation"
    >
        <ul class="nav flex-column flex-nowrap flex-grow-1">
            <template
                v-for="entry in entries"
                :key="entry.label"
            >
                <li
                    v-if="entry.type === 'divider'"
                    class="nav-divider"
                ></li>
                <AppSidebarNavTitle
                    v-else-if="entry.type === 'title'"
                    :label="entry.label"
                />
                <AppSidebarNavGroup
                    v-else-if="entry.type === 'group'"
                    :label="entry.label"
                    :icon="entry.icon"
                    :items="entry.items"
                    :current-path="currentPath"
                    @close="emit('close')"
                />
                <AppSidebarNavLink
                    v-else
                    :entry="entry"
                    :current-path="currentPath"
                    :bottom-aligned="entry.label === 'Docs'"
                    :featured="entry.label === 'Try CoreUI PRO'"
                    @close="emit('close')"
                />
            </template>
        </ul>
    </nav>
</template>
