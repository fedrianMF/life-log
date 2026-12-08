<script setup>
import { ref, useId } from 'vue';
import Icon from '../../Icon.vue';
import AppSidebarNavLink from './AppSidebarNavLink.vue';

defineProps({
    label: { type: String, required: true },
    icon: { type: String, default: '' },
    items: { type: Array, required: true },
    currentPath: { type: String, required: true },
});
const emit = defineEmits(['close']);
const expanded = ref(false);
const itemsId = useId();
</script>

<template>
    <li
        class="nav-group"
        :class="{ show: expanded }"
    >
        <button
            type="button"
            class="nav-link nav-group-toggle w-100 text-start"
            :aria-expanded="expanded"
            :aria-controls="itemsId"
            @click="expanded = !expanded"
        >
            <Icon
                v-if="icon"
                :name="icon"
                class="nav-icon"
                :size="20"
            />
            <span
                v-else
                class="nav-icon"
            >
                <span class="nav-icon-bullet"></span>
            </span>
            {{ label }}
        </button>
        <ul
            :id="itemsId"
            class="nav-group-items compact"
            :inert="!expanded"
        >
            <template
                v-for="item in items"
                :key="item.label"
            >
                <AppSidebarNavGroup
                    v-if="item.type === 'group'"
                    :label="item.label"
                    :items="item.items"
                    :current-path="currentPath"
                    @close="emit('close')"
                />
                <AppSidebarNavLink
                    v-else
                    :entry="item"
                    :current-path="currentPath"
                    bullet
                    @close="emit('close')"
                />
            </template>
        </ul>
    </li>
</template>
