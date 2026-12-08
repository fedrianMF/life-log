# Components and templates

## Use multi-word PascalCase names (A)

Single-word names can clash with current or future HTML elements. Use PascalCase for the file name and for the tag in templates.

Bad: `Form.vue`, `<form-item>` next to `<FormItem>` in the same project.

Good: `ProductForm.vue`, `<ProductForm />`.

## Use camelCase in script and kebab-case in templates for props and events (A)

This matches how JavaScript and HTML attributes are normally written, and Vue converts between them.

```vue
<!-- Parent template -->
<ProductRow :unit-price="price" @remove-item="removeItem" />
```

```js
// Inside ProductRow
defineProps({ unitPrice: { type: Number, required: true } });
defineEmits(['remove-item']);
```

## Keep a fixed order inside a single-file component (C)

A predictable order lets a reader find things without scanning the whole file. Use `<script setup>`, then `<template>`, then `<style>`. Inside the script: imports, props and emits, state, computed values, functions, lifecycle hooks.

## Give every `v-for` a stable key (A)

Vue uses the key to match old and new elements. An index key breaks when items are added, removed, or reordered: inputs keep the wrong value and transitions jump.

Bad:

```vue
<li v-for="(item, index) in items" :key="index">{{ item.name }}</li>
```

Good:

```vue
<li v-for="item in items" :key="item.id">{{ item.name }}</li>
```

An index key is acceptable only for a static list that never changes order.

## Never put `v-if` and `v-for` on the same element (A)

`v-if` runs before `v-for` in Vue 3, so the condition cannot see the loop variable, and the intent is unclear. Filter in a `computed` value instead.

Bad:

```vue
<li v-for="user in users" v-if="user.isActive" :key="user.id">{{ user.name }}</li>
```

Good:

```vue
<script setup>
const activeUsers = computed(() => props.users.filter((user) => user.isActive));
</script>

<template>
    <li v-for="user in activeUsers" :key="user.id">{{ user.name }}</li>
</template>
```

## Choose `v-if` or `v-show` by how often the block toggles (B)

`v-if` creates and destroys the block, so it is cheaper for content that is rarely shown. `v-show` only toggles `display`, so it is cheaper for content that toggles often, such as a menu.

## Render repeated navigation from data (B)

Keep navigation items, tabs, and similar lists in a plain array and render them with `v-for`. One hand-written block per item drifts apart over time.

```js
const links = [
    { label: 'Dashboard', href: '/dashboard', icon: 'speedometer' },
    { label: 'Reports', href: '/reports', icon: 'chart' },
];
```

## Render icons through one shared component (B)

Keep the icon library's imports in one shared icon component, and pass the icon name as a prop. Pages never import the icon package directly and never contain inline `<svg>` markup. Import named icons from the package root and only the ones the app renders, so the bundle stays small; check the production build after adding icons. Accessible names for icon-only controls are covered in the `web-accessibility-forms` skill.
