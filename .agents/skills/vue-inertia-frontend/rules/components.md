# Vue components

Source: Vue style guide (priority A = essential, B = strongly recommended, C = recommended, D = use with caution).

## Naming (A)

- Name components with multiple words in PascalCase, such as `EventForm.vue`. Single-word names clash with HTML elements.
- Use PascalCase for components in `<script setup>` and in templates.
- Use camelCase for props and events in JavaScript. Use kebab-case for them in templates.

## Props (B)

- Declare props with `defineProps` and a full definition: `type`, `required` or `default`, and a `validator` when the value has a fixed set of options.
- Use a default factory for object and array defaults: `default: () => []`.
- Never mutate a prop. Copy it into a local `ref` or derive a `computed` from it.

## Emits (B)

- Declare every event with `defineEmits`. Name events as a verb in kebab-case in templates, such as `update:modelValue` or `remove-photo`.

## State and reactivity (A/B)

- Use `ref` for local UI state and `computed` for derived values. Do not store derived values in a `ref` that must be kept in sync.
- Do not read `window`, `document`, or `localStorage` during setup. Use `onMounted` and clean up in `onBeforeUnmount`.
- Remove every global listener you add in the same component that added it.

## Templates (A)

- Always give `v-for` a stable `:key`. Use an id, not the array index, when items can change order.
- Do not use `v-if` and `v-for` on the same element. Filter in a `computed` instead.
- Use `v-if` when a block is rarely shown and `v-show` when it toggles often.

## Order inside a single-file component (C)

Keep this order: `<script setup>`, then `<template>`, then `<style>`. Inside the script: imports, props and emits, state, computed, functions, lifecycle hooks.

## Size and splitting (C)

- Split a component when it has its own state, is reused, or makes the parent hard to read.
- Do not split a template into one-use fragments only to shorten the file.
- Keep navigation data in a plain array and render it with `v-for`, not one block per item.
