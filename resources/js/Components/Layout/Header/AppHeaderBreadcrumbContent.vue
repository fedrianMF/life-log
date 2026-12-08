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
                    class="breadcrumb-link"
                >
                    {{ item.label }}
                </Link>
                <span v-else>{{ item.label }}</span>
            </li>
        </ol>
    </nav>
</template>

<style scoped>
.breadcrumb-link {
    position: relative;
}

.breadcrumb-link::after {
    position: absolute;
    inset-block-start: 50%;
    inset-inline: 0;
    min-inline-size: var(--ll-tap-size);
    min-block-size: var(--ll-tap-size);
    content: '';
    transform: translateY(-50%);
}
</style>
