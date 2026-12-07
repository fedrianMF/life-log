# Component API

## Props (A)

- Declare every prop with `defineProps` and a full definition: `type`, and either `required: true` or a `default`.
- Give a `validator` when the value has a fixed set of options.
- Keep the number of props small. More props than the component can explain in one sentence means it mixes responsibilities, or the page passes too much state.
- Use a factory for object and array defaults: `default: () => []`.
- Never mutate a prop. Copy it into a local `ref` or derive a `computed`.

## Emits (A)

- Declare every event with `defineEmits`. An undeclared event is a bug.
- Name events as verbs in camelCase in script and kebab-case in templates: `update:modelValue`, `remove-item`.
- Emit the intent, not the DOM event. Emit the data, not the raw `Event`.

## Two-way binding (A)

- Use `modelValue` and `update:modelValue` for inputs. Use `v-model` in the parent.
- An input wrapper forwards `modelValue` to the native input and re-emits `update:modelValue`. Do not read the native input's value through `ref` from outside.

## Slots (B)

- Use a default slot for content that the parent owns.
- Use a named slot only when the component has two or more places where the parent can put content.
- Give slots fallback content only when the fallback is the common case.

## Accessibility (A)

- Generate ids inside the component so two instances never clash. Use `useId()` (Vue 3.5+) or a passed-in `id` prop. Never hard-code the same id twice.
- Link labels to controls with `for` and `id`. Link error text with `aria-describedby`.
- A control inside a disabled `<fieldset>` is disabled by the fieldset. Do not add a second `disabled` prop that does the same thing.

## Examples

A field wrapper with `v-model`, a label, and an optional error:

```vue
<script setup>
import { useId } from 'vue';

const props = defineProps({
    modelValue: { type: String, default: '' },
    label: { type: String, required: true },
    type: { type: String, default: 'text' },
    error: { type: String, default: '' },
});
const emit = defineEmits(['update:modelValue']);

const inputId = useId();
const errorId = useId();
</script>

<template>
    <div>
        <label :for="inputId">{{ label }}</label>
        <input
            :id="inputId"
            :type="type"
            :value="modelValue"
            :aria-describedby="error ? errorId : undefined"
            @input="emit('update:modelValue', $event.target.value)"
        />
        <p v-if="error" :id="errorId">{{ error }}</p>
    </div>
</template>
```

A link that becomes a disabled button when it has no target:

```vue
<script setup>
defineProps({
    label: { type: String, required: true },
    href: { type: String, default: '' },
});
</script>

<template>
    <a v-if="href" :href="href">{{ label }}</a>
    <button v-else type="button" disabled>{{ label }}</button>
</template>
```

Note: a component with one responsibility. If the two branches start to diverge in styling or behavior, split them into two components.
