<script setup>
import AppHeaderDropdown from './AppHeaderDropdown.vue';
import Icon from '../../Icon.vue';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ user: { type: Object, required: true } });
const initials = computed(() =>
    (props.user.name || '')
        .trim()
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0].toUpperCase())
        .join(''),
);
</script>

<template>
    <AppHeaderDropdown
        panel-id="app-user-menu"
        :label="user.name ? `Account menu for ${user.name}` : 'Account menu'"
        toggle-class="py-0 pe-0 d-flex align-items-center"
        panel-class="pt-0"
    >
        <template #toggle>
            <span class="app-header-account-details d-flex flex-column text-end me-2 lh-sm">
                <span
                    v-if="user.name"
                    class="fw-semibold text-body text-truncate"
                >
                    {{ user.name }}
                </span>
                <span class="small text-body-secondary text-truncate">{{ user.email }}</span>
            </span>
            <span
                class="avatar avatar-md bg-body-secondary"
                aria-hidden="true"
            >
                <span
                    v-if="initials"
                    class="fw-semibold"
                >
                    {{ initials }}
                </span>
                <Icon
                    v-else
                    name="user"
                    :size="22"
                />
            </span>
        </template>
        <template #default="{ close }">
            <Link
                href="/logout"
                method="post"
                as="button"
                class="dropdown-item app-header-user-menu__item"
                @click="close(true)"
            >
                <Icon
                    name="logout"
                    class="me-2"
                />
                Logout
            </Link>
        </template>
    </AppHeaderDropdown>
</template>

<style scoped>
.app-header-account-details {
    min-inline-size: 0;
    max-inline-size: 11rem;
}

@media (width >= 992px) {
    .app-header-account-details {
        max-inline-size: 18rem;
    }
}
</style>
