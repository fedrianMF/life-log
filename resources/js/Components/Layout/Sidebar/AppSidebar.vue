<script setup>
import { navigation } from '../../../navigation.js';
import { nextTick, ref, watch } from 'vue';
import AppSidebarBackdrop from './AppSidebarBackdrop.vue';
import AppSidebarFooter from './AppSidebarFooter.vue';
import AppSidebarHeader from './AppSidebarHeader.vue';
import AppSidebarNav from './AppSidebarNav.vue';

const props = defineProps({
    currentPath: { type: String, required: true },
    isDesktop: { type: Boolean, required: true },
    open: { type: Boolean, required: true },
    hidden: { type: Boolean, required: true },
    narrow: { type: Boolean, required: true },
});
const emit = defineEmits(['close', 'toggle-narrow']);
const header = ref(null);

watch(
    () => props.open,
    async (isOpen) => {
        if (!isOpen) return;
        await nextTick();
        header.value?.focusCloseButton();
    },
);
</script>

<template>
    <aside
        id="app-sidebar"
        class="sidebar sidebar-dark sidebar-fixed border-end"
        :class="{ show: open, hide: isDesktop && hidden, 'sidebar-narrow': isDesktop && narrow }"
        :inert="(isDesktop && hidden) || (!isDesktop && !open)"
        aria-label="Primary navigation"
        @keydown.esc="emit('close')"
    >
        <AppSidebarHeader
            ref="header"
            @close="emit('close')"
        />
        <AppSidebarNav
            :entries="navigation"
            :current-path="currentPath"
            @close="emit('close')"
        />
        <AppSidebarFooter
            :narrow="narrow"
            @toggle-narrow="emit('toggle-narrow')"
        />
    </aside>

    <AppSidebarBackdrop
        v-if="open"
        @close="emit('close')"
    />
</template>
