<script setup>
import AppHeaderActions from './AppHeaderActions.vue';
import AppHeaderBreadcrumb from './AppHeaderBreadcrumb.vue';
import AppHeaderSearch from './AppHeaderSearch.vue';
import AppHeaderToggler from './AppHeaderToggler.vue';
import AppHeaderThemeMenu from './AppHeaderThemeMenu.vue';
import AppHeaderUserMenu from './AppHeaderUserMenu.vue';
import { ref } from 'vue';

defineProps({
    currentPath: { type: String, required: true },
    navigationExpanded: { type: Boolean, required: true },
    isDesktop: { type: Boolean, required: true },
    user: { type: Object, default: null },
    breadcrumbs: { type: Array, default: () => [] },
});
const emit = defineEmits(['toggle-navigation']);
const navigationToggle = ref(null);

defineExpose({ focusNavigationToggle: () => navigationToggle.value?.focus() });
</script>

<template>
    <header class="header header-sticky p-0 mb-4">
        <div class="container-fluid border-bottom px-4 app-header__top">
            <AppHeaderToggler
                ref="navigationToggle"
                :navigation-expanded="navigationExpanded"
                :is-desktop="isDesktop"
                @toggle-navigation="emit('toggle-navigation')"
            />
            <AppHeaderSearch />
            <AppHeaderActions :current-path="currentPath" />
            <ul class="header-nav ms-auto ms-lg-0">
                <li class="nav-item py-1">
                    <div
                        class="vr h-100 mx-2 text-body text-opacity-75"
                        aria-hidden="true"
                    ></div>
                </li>
                <AppHeaderThemeMenu />
                <li class="nav-item py-1">
                    <div
                        class="vr h-100 mx-2 text-body text-opacity-75"
                        aria-hidden="true"
                    ></div>
                </li>
                <AppHeaderUserMenu
                    v-if="user"
                    :user="user"
                />
            </ul>
        </div>
        <AppHeaderBreadcrumb
            v-if="breadcrumbs.length"
            :items="breadcrumbs"
        />
    </header>
</template>

<style scoped>
.app-header__top {
    min-height: calc(var(--ll-header-row-height) + var(--cui-border-width));
}
</style>
