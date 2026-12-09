<script setup>
import AppFooter from '../Components/Layout/AppFooter.vue';
import AppHeader from '../Components/Layout/Header/AppHeader.vue';
import AppSidebar from '../Components/Layout/Sidebar/AppSidebar.vue';
import { usePage } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';

defineProps({
    breadcrumbs: { type: Array, default: () => [] },
});

const page = usePage();
const sidebarOpen = ref(false);
const sidebarHidden = ref(false);
const sidebarNarrow = ref(false);
const isDesktop = ref(false);
const header = ref(null);

const currentPath = computed(() => page.url.split('?')[0]);
const successMessage = computed(() => page.props.flash?.success);

let desktopQuery;

async function closeSidebar() {
    if (!sidebarOpen.value) return;
    sidebarOpen.value = false;
    await nextTick();
    header.value?.focusNavigationToggle();
}

function toggleSidebar() {
    if (isDesktop.value) {
        sidebarHidden.value = !sidebarHidden.value;
        return;
    }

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
        :hidden="sidebarHidden"
        :narrow="sidebarNarrow"
        @close="closeSidebar"
        @toggle-narrow="sidebarNarrow = !sidebarNarrow"
    />

    <div
        class="app-wrapper wrapper d-flex flex-column min-vh-100"
        :class="{
            'app-wrapper--narrow': sidebarNarrow,
            'app-wrapper--hidden': isDesktop && sidebarHidden,
        }"
        :inert="sidebarOpen"
    >
        <AppHeader
            ref="header"
            :current-path="currentPath"
            :navigation-expanded="isDesktop ? !sidebarHidden : sidebarOpen"
            :is-desktop="isDesktop"
            :user="page.props.auth?.user"
            :breadcrumbs="breadcrumbs"
            @toggle-navigation="toggleSidebar"
        />

        <main class="body flex-grow-1">
            <div class="container-lg px-3 px-lg-4 pb-4">
                <p
                    v-if="successMessage"
                    class="alert alert-success"
                    role="status"
                >
                    {{ successMessage }}
                </p>
                <slot />
            </div>
        </main>

        <AppFooter />
    </div>
</template>
