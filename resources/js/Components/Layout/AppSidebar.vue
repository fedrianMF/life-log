<script setup>
import Icon from '../Icon.vue';
import { navigation } from '../../navigation.js';
import { Link } from '@inertiajs/vue3';
import { nextTick, ref, watch } from 'vue';

const props = defineProps({
    currentPath: { type: String, required: true },
    isDesktop: { type: Boolean, required: true },
    open: { type: Boolean, required: true },
    narrow: { type: Boolean, required: true },
});
const emit = defineEmits(['close', 'toggle-narrow']);
const closeButton = ref(null);
const expandedGroups = ref(new Set());

function toggleGroup(label) {
    const nextGroups = new Set(expandedGroups.value);
    if (nextGroups.has(label)) nextGroups.delete(label);
    else nextGroups.add(label);
    expandedGroups.value = nextGroups;
}

watch(
    () => props.open,
    async (isOpen) => {
        if (!isOpen) return;
        await nextTick();
        closeButton.value?.focus();
    },
);
</script>

<template>
    <aside
        id="app-sidebar"
        class="sidebar sidebar-dark sidebar-fixed border-end"
        :class="{ show: open, 'sidebar-narrow': isDesktop && narrow }"
        :inert="!isDesktop && !open"
        aria-label="Primary navigation"
        @keydown.esc="emit('close')"
    >
        <div class="sidebar-header border-bottom">
            <Link
                href="/events"
                class="sidebar-brand me-auto text-decoration-none"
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
                ref="closeButton"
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
                <template
                    v-for="entry in navigation"
                    :key="entry.label"
                >
                    <li
                        v-if="entry.type === 'title'"
                        class="nav-title"
                    >
                        {{ entry.label }}
                    </li>
                    <li
                        v-else-if="entry.type === 'group'"
                        class="nav-group"
                        :class="{ show: expandedGroups.has(entry.label) }"
                    >
                        <button
                            type="button"
                            class="nav-link nav-group-toggle w-100 text-start"
                            :aria-expanded="expandedGroups.has(entry.label)"
                            :aria-controls="`nav-group-${entry.label.toLowerCase()}`"
                            @click="toggleGroup(entry.label)"
                        >
                            <Icon
                                :name="entry.icon"
                                class="nav-icon"
                                :size="20"
                            />
                            {{ entry.label }}
                        </button>
                        <ul
                            :id="`nav-group-${entry.label.toLowerCase()}`"
                            class="nav-group-items compact"
                            :inert="!expandedGroups.has(entry.label)"
                        >
                            <li
                                v-for="item in entry.items"
                                :key="item.label"
                                class="nav-item"
                            >
                                <a
                                    v-if="item.disabled"
                                    href="#"
                                    class="nav-link"
                                    aria-disabled="true"
                                    tabindex="-1"
                                    @click.prevent
                                >
                                    <span class="nav-icon">
                                        <span class="nav-icon-bullet"></span>
                                    </span>
                                    {{ item.label }}
                                    <span
                                        v-if="item.badge"
                                        class="badge badge-sm ms-auto"
                                        :class="item.badge === 'PRO' ? 'bg-danger' : 'bg-success'"
                                    >
                                        {{ item.badge }}
                                    </span>
                                </a>
                                <Link
                                    v-else
                                    :href="item.href"
                                    class="nav-link"
                                    :class="{ active: item.href === currentPath }"
                                    :aria-current="item.href === currentPath ? 'page' : undefined"
                                    @click="emit('close')"
                                >
                                    <span class="nav-icon">
                                        <span class="nav-icon-bullet"></span>
                                    </span>
                                    {{ item.label }}
                                    <span
                                        v-if="item.badge"
                                        class="badge badge-sm bg-success ms-auto"
                                    >
                                        {{ item.badge }}
                                    </span>
                                </Link>
                            </li>
                        </ul>
                    </li>
                    <li
                        v-else
                        class="nav-item"
                    >
                        <a
                            v-if="entry.disabled"
                            href="#"
                            class="nav-link"
                            aria-disabled="true"
                            tabindex="-1"
                            @click.prevent
                        >
                            <Icon
                                :name="entry.icon"
                                class="nav-icon"
                                :size="20"
                            />
                            {{ entry.label }}
                            <span
                                v-if="entry.badge"
                                class="badge badge-sm ms-auto"
                                :class="entry.badge === 'PRO' ? 'bg-danger' : 'bg-info'"
                            >
                                {{ entry.badge }}
                            </span>
                        </a>
                        <Link
                            v-else
                            :href="entry.href"
                            class="nav-link"
                            :class="{ active: entry.href === currentPath }"
                            :aria-current="entry.href === currentPath ? 'page' : undefined"
                            @click="emit('close')"
                        >
                            <Icon
                                :name="entry.icon"
                                class="nav-icon"
                                :size="20"
                            />
                            {{ entry.label }}
                            <span
                                v-if="entry.badge"
                                class="badge badge-sm bg-info ms-auto"
                            >
                                {{ entry.badge }}
                            </span>
                        </Link>
                    </li>
                </template>
            </ul>
        </nav>

        <div class="sidebar-footer border-top d-none d-md-flex">
            <button
                type="button"
                class="sidebar-toggler app-tap-target"
                :aria-label="narrow ? 'Expand sidebar' : 'Collapse sidebar'"
                :aria-pressed="narrow"
                @click="emit('toggle-narrow')"
            ></button>
        </div>
    </aside>

    <button
        v-if="open"
        type="button"
        tabindex="-1"
        class="sidebar-backdrop d-lg-none"
        aria-label="Close navigation"
        @click="emit('close')"
    ></button>
</template>

<style scoped>
.sidebar-backdrop {
    position: fixed;
    inset: 0;
    z-index: 1030;
    background: var(--cui-backdrop-bg);
    border: 0;
    opacity: var(--cui-backdrop-opacity);
}

.sidebar-toggler {
    min-width: var(--ll-tap-size);
    min-height: var(--ll-tap-size);
}
</style>
