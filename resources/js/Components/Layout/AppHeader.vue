<script setup>
import AppBreadcrumb from './AppBreadcrumb.vue';
import ThemeMenu from './ThemeMenu.vue';
import UserMenu from './UserMenu.vue';
import Icon from '../Icon.vue';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    breadcrumbs: { type: Array, required: true },
    navigationExpanded: { type: Boolean, required: true },
    user: { type: Object, default: null },
});
const emit = defineEmits(['toggle-navigation']);
const navigationToggle = ref(null);

defineExpose({ focusNavigationToggle: () => navigationToggle.value?.focus() });
</script>

<template>
    <header class="header header-sticky p-0 mb-4">
        <div
            class="container-fluid border-bottom px-4 d-flex align-items-center gap-2 app-header-inner"
        >
            <button
                ref="navigationToggle"
                type="button"
                class="header-toggler d-lg-none app-tap-target"
                aria-controls="app-sidebar"
                :aria-expanded="navigationExpanded"
                aria-label="Toggle navigation"
                @click="emit('toggle-navigation')"
            >
                <Icon
                    name="menu"
                    :size="24"
                />
            </button>
            <div class="header-nav ms-auto d-flex align-items-center gap-2">
                <Link
                    href="/events/create"
                    class="nav-link app-tap-target d-flex align-items-center gap-1"
                >
                    <Icon
                        name="plus"
                        :size="18"
                    />
                    <span>Capture</span>
                </Link>
                <div
                    class="vr my-2"
                    aria-hidden="true"
                ></div>
                <ThemeMenu />
                <UserMenu
                    v-if="user"
                    :user="user"
                />
            </div>
        </div>
        <div class="container-fluid px-4 py-2">
            <AppBreadcrumb :items="breadcrumbs" />
        </div>
    </header>
</template>

<style scoped>
.app-header-inner {
    min-height: 4rem;
}
</style>
