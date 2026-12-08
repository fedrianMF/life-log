# Reactivity, lifecycle, and browser APIs

## Use `ref` for state and `computed` for derived values (A)

A derived value stored in a `ref` has to be kept in sync by hand, and sooner or later it drifts. Derive it with `computed`, which updates itself and is cached.

Bad:

```js
const items = ref([]);
const total = ref(0);

watch(items, () => {
    total.value = items.value.reduce((sum, item) => sum + item.price, 0);
});
```

Good:

```js
const items = ref([]);
const total = computed(() => items.value.reduce((sum, item) => sum + item.price, 0));
```

## Use a watcher only for side effects (B)

Watchers are for effects outside Vue's state: saving a draft, calling an API, or syncing with a browser API. If the watcher only sets another piece of state, it should be a `computed` value.

## Touch browser globals only after mount (A)

`window`, `document`, `localStorage`, and `matchMedia` are not available during server-side rendering, and the DOM does not exist yet during setup. Read them in `onMounted`. Wrap `localStorage` in `try`/`catch`, because it throws in some private modes.

Bad:

```js
const savedTheme = localStorage.getItem('theme');
```

Good:

```js
const savedTheme = ref(null);

onMounted(() => {
    try {
        savedTheme.value = localStorage.getItem('theme');
    } catch {
        savedTheme.value = null;
    }
});
```

## Remove every listener you add (A)

A global listener that is never removed keeps running after the component is gone, leaks memory, and fires twice when the component mounts again. Remove it in `onBeforeUnmount`, in the same component that added it.

```js
function closeOnEscape(event) {
    if (event.key === 'Escape') {
        isOpen.value = false;
    }
}

onMounted(() => document.addEventListener('keydown', closeOnEscape));
onBeforeUnmount(() => document.removeEventListener('keydown', closeOnEscape));
```

A composable that adds listeners cleans them up the same way, so every caller gets the cleanup for free.

## Keep one owner per piece of state (B)

If two components need the same state, lift it to their common parent or move it into a composable. Do not keep two copies and sync them with watchers.
