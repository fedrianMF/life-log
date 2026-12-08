# Component API: props, emits, v-model, and slots

A component's props, events, and slots are its contract. Keep the contract small, explicit, and typed so a reader understands the component without opening it.

## Declare every prop fully (A)

Give each prop a `type` and either `required: true` or a `default`. Add a `validator` when the value has a fixed set of options. Use a factory for object and array defaults, so instances do not share one object.

Bad:

```js
defineProps(['status', 'items']);
```

Good:

```js
defineProps({
    status: {
        type: String,
        default: 'draft',
        validator: (value) => ['draft', 'published', 'archived'].includes(value),
    },
    items: { type: Array, default: () => [] },
});
```

## Never mutate a prop (A)

The parent owns the prop. A child that changes it creates two sources of truth, and Vue warns at runtime. Copy the value into a local `ref`, or derive a `computed` value.

Bad:

```js
const props = defineProps({ quantity: { type: Number, required: true } });
props.quantity++;
```

Good:

```js
const props = defineProps({ quantity: { type: Number, required: true } });
const emit = defineEmits(['update:quantity']);

function increment() {
    emit('update:quantity', props.quantity + 1);
}
```

## Keep the number of props small (B)

If you cannot describe what the props do in one sentence, the component mixes responsibilities or the parent passes too much state. Boolean props that switch large parts of the template usually mean two components.

## Declare every event and emit intent, not DOM events (A)

An undeclared event is a bug waiting to happen. Name events as verbs, and emit the data the parent needs, not the raw DOM `Event`.

Bad:

```vue
<button @click="$emit('click', $event)">Remove</button>
```

Good:

```vue
<script setup>
const props = defineProps({ itemId: { type: Number, required: true } });
const emit = defineEmits(['remove-item']);
</script>

<template>
    <button type="button" @click="emit('remove-item', props.itemId)">Remove</button>
</template>
```

## Use `modelValue` for two-way binding (A)

Inputs and input wrappers accept `modelValue` and emit `update:modelValue`, so the parent can use `v-model`. Do not read a child's native input through a template ref from outside. On Vue 3.4+, `defineModel()` is an equivalent shorthand; use whichever the project already uses.

```vue
<script setup>
defineProps({ modelValue: { type: String, default: '' } });
const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <input :value="modelValue" @input="emit('update:modelValue', $event.target.value)" />
</template>
```

## Generate ids inside the component (A)

Two instances of the same component must never render the same `id`, or labels and `aria-describedby` point to the wrong element. Use `useId()` (Vue 3.5+) or accept an `id` prop.

```vue
<script setup>
import { useId } from 'vue';

defineProps({
    modelValue: { type: String, default: '' },
    label: { type: String, required: true },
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
            :value="modelValue"
            :aria-invalid="error ? 'true' : undefined"
            :aria-describedby="error ? errorId : undefined"
            @input="emit('update:modelValue', $event.target.value)"
        />
        <p v-if="error" :id="errorId">{{ error }}</p>
    </div>
</template>
```

## Use slots for content the parent owns (B)

Use the default slot for content that belongs to the parent. Add a named slot only when the component has two or more places for parent content. Give a slot fallback content only when the fallback is the common case.

## Do not duplicate what the platform already does (B)

A control inside a disabled `<fieldset>` is already disabled. Do not add a `disabled` prop that does the same thing.
