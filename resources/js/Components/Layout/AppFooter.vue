<script setup>
const currentYear = new Date().getFullYear();
</script>

<template>
    <footer class="footer px-4">
        <div>Life Log &copy; {{ currentYear }}</div>
        <div class="ms-auto text-body-secondary">Personal activity log</div>
    </footer>
</template>
