<script setup>
import HeaderDropdown from './HeaderDropdown.vue';
import Icon from '../Icon.vue';
import { Link } from '@inertiajs/vue3';

defineProps({ user: { type: Object, required: true } });
</script>

<template>
    <HeaderDropdown
        panel-id="app-user-menu"
        :label="`Account menu for ${user.name}`"
        toggle-class="gap-2 text-decoration-none"
        panel-class="app-user-menu"
    >
        <template #toggle>
            <span
                class="avatar avatar-md bg-body-secondary"
                aria-hidden="true"
            >
                <Icon
                    name="user"
                    :size="22"
                />
            </span>
            <span class="d-none d-md-inline text-body fw-medium">{{ user.name }}</span>
            <Icon
                name="chevronDown"
                :size="16"
            />
        </template>
        <template #default="{ close }">
            <div class="px-3 py-2">
                <div class="fw-semibold text-body">{{ user.name }}</div>
                <div class="small text-body-secondary text-break">{{ user.email }}</div>
            </div>
            <div class="dropdown-divider"></div>
            <Link
                href="/logout"
                method="post"
                as="button"
                class="dropdown-item d-flex align-items-center gap-2"
                @click="close(true)"
            >
                <Icon
                    name="logout"
                    :size="20"
                />
                Log out
            </Link>
        </template>
    </HeaderDropdown>
</template>
