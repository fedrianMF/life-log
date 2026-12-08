<script setup>
import AppFooter from '../Components/Layout/AppFooter.vue';
import AppHeader from '../Components/Layout/Header/AppHeader.vue';
import AppSidebar from '../Components/Layout/Sidebar/AppSidebar.vue';
import { usePage } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';

const page = usePage();
const sidebarOpen = ref(false);
const sidebarNarrow = ref(false);
const isDesktop = ref(false);
const header = ref(null);

const currentPath = computed(() => page.url.split('?')[0]);
const pageTitle = computed(() => {
    if (currentPath.value === '/events/create') return 'Capture';
    if (/^\/events\/[^/]+\/edit$/.test(currentPath.value)) return 'Edit entry';
    if (currentPath.value === '/') return 'Dashboard';
    return 'Timeline';
});
const breadcrumbs = computed(() => {
    if (pageTitle.value === 'Dashboard') return [{ label: 'Home' }, { label: 'Dashboard' }];
    const home = { label: 'Home', href: '/' };
    if (pageTitle.value === 'Timeline') return [home, { label: 'Timeline' }];
    return [home, { label: 'Timeline', href: '/events' }, { label: pageTitle.value }];
});

let desktopQuery;

async function closeSidebar() {
    if (!sidebarOpen.value) return;
    sidebarOpen.value = false;
    await nextTick();
    header.value?.focusNavigationToggle();
}

function toggleSidebar() {
    if (sidebarOpen.value) closeSidebar();
    else sidebarOpen.value = true;
}

function handleBreakpointChange(event) {
    isDesktop.value = event.matches;
    if (event.matches) sidebarOpen.value = false;
}

onMounted(() => {
    desktopQuery = window.matchMedia('(min-width: 992px)');
    handleBreakpointChange(desktopQuery);
    desktopQuery.addEventListener('change', handleBreakpointChange);
});

onBeforeUnmount(() => desktopQuery?.removeEventListener('change', handleBreakpointChange));
</script>

<template>
    <AppSidebar
        :current-path="currentPath"
        :is-desktop="isDesktop"
        :open="sidebarOpen"
        :narrow="sidebarNarrow"
        @close="closeSidebar"
        @toggle-narrow="sidebarNarrow = !sidebarNarrow"
    />

    <div
        class="app-wrapper wrapper d-flex flex-column min-vh-100"
        :class="{ 'app-wrapper--narrow': sidebarNarrow }"
        :inert="sidebarOpen"
    >
        <AppHeader
            ref="header"
            :breadcrumbs="breadcrumbs"
            :current-path="currentPath"
            :navigation-expanded="sidebarOpen"
            :user="page.props.auth?.user"
            @toggle-navigation="toggleSidebar"
        />

        <main class="body flex-grow-1">
            <div class="container-fluid px-3 px-lg-4 pb-4">
                <slot />
            </div>
        </main>

        <AppFooter />
    </div>
</template>
