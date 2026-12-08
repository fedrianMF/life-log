<script setup>
defineProps({ label: { type: String, required: true } });
</script>

<template>
    <li class="nav-title">{{ label }}</li>
</template>
