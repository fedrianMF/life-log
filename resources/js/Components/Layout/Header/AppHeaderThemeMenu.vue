<script setup>
import AppHeaderDropdown from './AppHeaderDropdown.vue';
import Icon from '../../Icon.vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

const theme = ref('auto');
const themeOptions = [
    { value: 'light', label: 'Light', icon: 'sun' },
    { value: 'dark', label: 'Dark', icon: 'moon' },
    { value: 'auto', label: 'Auto', icon: 'contrast' },
];
const activeThemeIcon = computed(
    () => themeOptions.find((option) => option.value === theme.value).icon,
);

let colorSchemeQuery;

function applyTheme() {
    const resolvedTheme =
        theme.value === 'auto' ? (colorSchemeQuery.matches ? 'dark' : 'light') : theme.value;

    document.documentElement.setAttribute('data-coreui-theme', resolvedTheme);
}

function selectTheme(selectedTheme) {
    theme.value = selectedTheme;
    applyTheme();

    try {
        localStorage.setItem('life-log-theme', selectedTheme);
    } catch {
        // The selected theme still applies when storage is unavailable.
    }
}

onMounted(() => {
    try {
        const savedTheme = localStorage.getItem('life-log-theme');
        if (themeOptions.some((option) => option.value === savedTheme)) theme.value = savedTheme;
    } catch {
        // Use the system preference when storage is unavailable.
    }

    colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');
    colorSchemeQuery.addEventListener('change', applyTheme);
    applyTheme();
});

onBeforeUnmount(() => colorSchemeQuery?.removeEventListener('change', applyTheme));
</script>

<template>
    <AppHeaderDropdown
        panel-id="app-theme-menu"
        label="Choose color mode"
        toggle-class="py-2 px-2 d-flex align-items-center"
        panel-class="app-theme-menu"
        panel-tag="ul"
    >
        <template #toggle>
            <Icon
                :name="activeThemeIcon"
                class="icon-lg"
            />
        </template>
        <template #default="{ close }">
            <li
                v-for="option in themeOptions"
                :key="option.value"
            >
                <button
                    type="button"
                    class="dropdown-item d-flex align-items-center"
                    :class="{ active: theme === option.value }"
                    :aria-pressed="theme === option.value"
                    @click="
                        selectTheme(option.value);
                        close(true);
                    "
                >
                    <Icon
                        :name="option.icon"
                        class="icon-lg me-3"
                    />
                    {{ option.label }}
                </button>
            </li>
        </template>
    </AppHeaderDropdown>
</template>
