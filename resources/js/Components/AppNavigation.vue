<script setup>
import Icon from './Icon.vue';
import { Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    currentPath: { type: String, required: true },
    isDesktop: { type: Boolean, required: true },
    sidebarOpen: { type: Boolean, required: true },
    sidebarNarrow: { type: Boolean, required: true },
});
const emit = defineEmits(['close']);

const sidebar = ref(null);
const navItems = [
    { label: 'Timeline', href: '/', icon: 'home' },
    { label: 'Capture', href: '/events/create', icon: 'plus' },
    { label: 'Stats', icon: 'stats' },
];

watch(
    () => props.sidebarOpen,
    (isOpen) => {
        if (isOpen) sidebar.value.querySelector('.btn-close').focus();
    },
    { flush: 'post' },
);
</script>

<template>
    <div
        id="app-sidebar"
        ref="sidebar"
        :inert="!isDesktop && !sidebarOpen"
        @keydown.esc="!isDesktop && emit('close')"
        class="sidebar sidebar-dark sidebar-fixed border-end"
        :class="{ show: sidebarOpen, 'sidebar-narrow': isDesktop && sidebarNarrow }"
    >
        <div class="sidebar-header border-bottom">
            <Link
                href="/"
                class="sidebar-brand app-tap-target text-decoration-none"
                aria-label="Life Log"
                @click="emit('close')"
            >
                <span class="sidebar-brand-full fw-semibold fs-4">Life Log</span>
                <span
                    class="sidebar-brand-narrow fw-semibold fs-4"
                    aria-hidden="true"
                >
                    LL
                </span>
            </Link>
            <button
                type="button"
                class="btn-close btn-close-white d-lg-none app-tap-target"
                aria-label="Close navigation"
                @click="emit('close')"
            ></button>
        </div>

        <nav
            class="sidebar-nav"
            aria-label="Primary navigation"
        >
            <ul class="nav flex-column flex-nowrap">
                <li
                    v-for="item in navItems"
                    :key="item.label"
                    class="nav-item w-100"
                >
                    <Link
                        v-if="item.href"
                        :href="item.href"
                        class="nav-link app-navigation-link"
                        :class="{ active: item.href === currentPath }"
                        :aria-current="item.href === currentPath ? 'page' : undefined"
                        @click="emit('close')"
                    >
                        <Icon
                            :name="item.icon"
                            class="nav-icon"
                        />
                        {{ item.label }}
                    </Link>
                    <button
                        v-else
                        type="button"
                        class="nav-link app-navigation-link app-navigation-placeholder w-100"
                        disabled
                    >
                        <Icon
                            :name="item.icon"
                            class="nav-icon"
                        />
                        {{ item.label }}
                    </button>
                </li>
            </ul>
        </nav>
    </div>

    <button
        v-if="sidebarOpen"
        type="button"
        tabindex="-1"
        class="sidebar-backdrop d-lg-none"
        aria-label="Close navigation"
        @click="emit('close')"
    ></button>

    <slot />

    <nav
        class="mobile-navigation d-lg-none"
        aria-label="Mobile navigation"
        :inert="sidebarOpen"
    >
        <template
            v-for="item in navItems"
            :key="item.label"
        >
            <Link
                v-if="item.href"
                :href="item.href"
                class="mobile-navigation-item"
                :class="{
                    active: item.href === currentPath,
                    'mobile-navigation-capture': item.icon === 'plus',
                }"
                :aria-current="item.href === currentPath ? 'page' : undefined"
            >
                <span
                    v-if="item.icon === 'plus'"
                    class="mobile-navigation-capture-icon"
                >
                    <Icon
                        name="plus"
                        :size="30"
                    />
                </span>
                <Icon
                    v-else
                    :name="item.icon"
                />
                <span>{{ item.label }}</span>
            </Link>
            <button
                v-else
                type="button"
                class="mobile-navigation-item mobile-navigation-placeholder"
                disabled
            >
                <Icon :name="item.icon" />
                <span>{{ item.label }}</span>
            </button>
        </template>
    </nav>
</template>

<style scoped>
.sidebar-brand {
    color: var(--cui-sidebar-brand-color);
}

.sidebar-backdrop {
    position: fixed;
    inset: 0;
    z-index: 1030;
    background: var(--cui-backdrop-bg);
    border: 0;
    opacity: var(--cui-backdrop-opacity);
}

.mobile-navigation {
    position: fixed;
    inset-block-end: 0;
    inset-inline: 0;
    z-index: 1025;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    align-items: end;
    min-height: var(--ll-mobile-nav-height);
    padding-block-end: env(safe-area-inset-bottom);
    background: var(--cui-body-bg);
    border-top: var(--cui-border-width) solid var(--cui-border-color);
    box-shadow: var(--cui-box-shadow-sm);
}

.mobile-navigation-item {
    display: flex;
    flex-direction: column;
    gap: 0.2rem;
    align-items: center;
    justify-content: center;
    min-width: 0;
    min-height: var(--ll-mobile-nav-height);
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--cui-secondary-color);
    text-decoration: none;
}

.mobile-navigation-item.active {
    color: var(--cui-primary);
}

.mobile-navigation-capture {
    position: relative;
    color: var(--cui-primary);
}

.mobile-navigation-capture-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 3.5rem;
    height: 3.5rem;
    margin-top: -1.5rem;
    color: var(--cui-white);
    background: var(--cui-primary);
    border: calc(3 * var(--cui-border-width)) solid var(--cui-body-bg);
    border-radius: 50%;
    box-shadow: var(--cui-box-shadow-sm);
}

.app-navigation-link {
    min-block-size: var(--ll-tap-size);
}

.app-navigation-placeholder,
.mobile-navigation-placeholder {
    background: transparent;
    border: 0;
}

@media (prefers-reduced-motion: reduce) {
    .sidebar {
        transition: none;
    }
}
</style>
