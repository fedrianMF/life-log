<script setup>
import Icon from '../../Icon.vue';
</script>

<template>
    <div class="header-search input-group">
        <span
            class="input-group-text"
            aria-hidden="true"
        >
            <Icon name="search" />
        </span>
        <input
            class="form-control"
            type="search"
            placeholder="Search"
            aria-label="Search (unavailable)"
            disabled
        />
    </div>
</template>

<style scoped>
.header-search {
    flex-basis: 100%;
    order: 1;
    margin-block: var(--ll-space-2);
}

@media (width >= 992px) {
    .header-search {
        flex-basis: auto;
        order: 0;
        width: 14rem;
        margin-block: 0;
    }
}
</style>
