<script setup>
import { Link } from '@inertiajs/vue3';
import Icon from '../../Icon.vue';

const props = defineProps({
    entry: { type: Object, required: true },
    currentPath: { type: String, required: true },
    bullet: { type: Boolean, default: false },
    bottomAligned: { type: Boolean, default: false },
    featured: { type: Boolean, default: false },
});
const emit = defineEmits(['close']);

function badgeClass() {
    if (props.entry.badge === 'PRO') return 'bg-danger';
    return props.bullet ? 'bg-success' : 'bg-info';
}
</script>

<template>
    <li
        class="nav-item"
        :class="{ 'mt-auto': bottomAligned }"
    >
        <span
            v-if="entry.disabled || !entry.href"
            class="nav-link"
            aria-disabled="true"
            :class="{ 'text-primary fw-semibold': featured }"
        >
            <span
                v-if="bullet"
                class="nav-icon"
            >
                <span class="nav-icon-bullet"></span>
            </span>
            <Icon
                v-else
                :name="entry.icon"
                class="nav-icon"
                :class="{ 'text-primary': featured }"
                :size="20"
            />
            {{ entry.label }}
            <span
                v-if="entry.badge"
                class="badge badge-sm ms-auto"
                :class="badgeClass()"
            >
                {{ entry.badge }}
            </span>
        </span>
        <Link
            v-else
            :href="entry.href"
            class="nav-link"
            :class="{ active: entry.href === currentPath, 'text-primary fw-semibold': featured }"
            :aria-current="entry.href === currentPath ? 'page' : undefined"
            @click="emit('close')"
        >
            <span
                v-if="bullet"
                class="nav-icon"
            >
                <span class="nav-icon-bullet"></span>
            </span>
            <Icon
                v-else
                :name="entry.icon"
                class="nav-icon"
                :class="{ 'text-primary': featured }"
                :size="20"
            />
            {{ entry.label }}
            <span
                v-if="entry.badge"
                class="badge badge-sm ms-auto"
                :class="badgeClass()"
            >
                {{ entry.badge }}
            </span>
        </Link>
    </li>
</template>
