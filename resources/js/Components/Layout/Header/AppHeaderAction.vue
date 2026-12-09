<script setup>
import { Link } from '@inertiajs/vue3';
import Icon from '../../Icon.vue';

defineProps({
    icon: { type: String, required: true },
    label: { type: String, required: true },
    href: { type: String, default: '' },
    active: { type: Boolean, default: false },
});
</script>

<template>
    <li class="nav-item">
        <Link
            v-if="href"
            :href="href"
            class="nav-link app-tap-target"
            :aria-label="label"
            :aria-current="active ? 'page' : undefined"
        >
            <Icon
                :name="icon"
                class="icon-lg"
            />
        </Link>
        <span
            v-else
            class="nav-link app-tap-target"
            :aria-label="label"
            aria-disabled="true"
        >
            <Icon
                :name="icon"
                class="icon-lg"
            />
        </span>
    </li>
</template>
