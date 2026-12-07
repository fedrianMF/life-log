<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    items: { type: Array, required: true },
});
</script>

<template>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb my-0">
            <li
                v-for="(item, index) in items"
                :key="item.label"
                class="breadcrumb-item"
                :class="{ active: index === items.length - 1 }"
                :aria-current="index === items.length - 1 ? 'page' : undefined"
            >
                <Link
                    v-if="item.href && index !== items.length - 1"
                    :href="item.href"
                    class="app-tap-target"
                >
                    {{ item.label }}
                </Link>
                <span v-else>{{ item.label }}</span>
            </li>
        </ol>
    </nav>
</template>
