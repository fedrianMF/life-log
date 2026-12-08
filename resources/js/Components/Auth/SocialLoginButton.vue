<script setup>
import Icon from '../Icon.vue';

defineProps({
    provider: {
        type: String,
        required: true,
        validator: (provider) => ['google', 'apple'].includes(provider),
    },
    label: { type: String, required: true },
    href: { type: String, default: '' },
});
</script>

<template>
    <a
        v-if="href"
        :href="href"
        class="btn btn-outline w-100 app-tap-target d-inline-flex align-items-center justify-content-center"
    >
        <Icon
            :name="provider"
            :size="20"
            :class="provider === 'google' ? 'me-2' : 'me-1'"
        />
        {{ label }}
    </a>
    <button
        v-else
        type="button"
        class="btn btn-outline w-100 app-tap-target d-inline-flex align-items-center justify-content-center"
        disabled
    >
        <Icon
            :name="provider"
            :size="20"
            :class="provider === 'google' ? 'me-2' : 'me-1'"
        />
        {{ label }}
    </button>
</template>
