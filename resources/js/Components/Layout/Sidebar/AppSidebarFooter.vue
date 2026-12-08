<script setup>
defineProps({ narrow: { type: Boolean, required: true } });
const emit = defineEmits(['toggle-narrow']);
</script>

<template>
    <div class="sidebar-footer border-top d-none d-md-flex">
        <button
            type="button"
            class="sidebar-toggler ms-auto"
            :aria-label="narrow ? 'Expand sidebar' : 'Collapse sidebar'"
            :aria-pressed="narrow"
            @click="emit('toggle-narrow')"
        ></button>
    </div>
</template>

<style scoped>
.sidebar-footer {
    min-height: var(--ll-tap-size);
    padding-block: 0;
}

.sidebar-toggler {
    box-sizing: border-box;
    width: var(--ll-tap-size);
    height: var(--ll-tap-size);
    padding: 0;
}

.sidebar-toggler::before {
    top: 50%;
    left: 50%;
    width: calc(var(--cui-sidebar-toggler-width) + var(--ll-space-2));
    height: calc(var(--cui-sidebar-toggler-height) + var(--ll-space-2));
    translate: -50% -50%;
}
</style>
