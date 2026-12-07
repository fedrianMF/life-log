<script setup>
import HeaderDropdown from './HeaderDropdown.vue';
import Icon from '../Icon.vue';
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
    <HeaderDropdown
        panel-id="app-theme-menu"
        label="Choose color mode"
    >
        <template #toggle>
            <Icon :name="activeThemeIcon" />
        </template>
        <template #default="{ close }">
            <ul class="list-unstyled mb-0">
                <li
                    v-for="option in themeOptions"
                    :key="option.value"
                >
                    <button
                        type="button"
                        class="dropdown-item d-flex align-items-center gap-2"
                        :class="{ active: theme === option.value }"
                        :aria-pressed="theme === option.value"
                        @click="
                            selectTheme(option.value);
                            close(true);
                        "
                    >
                        <Icon
                            :name="option.icon"
                            :size="20"
                        />
                        {{ option.label }}
                    </button>
                </li>
            </ul>
        </template>
    </HeaderDropdown>
</template>
