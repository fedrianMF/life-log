# Forms with useForm

## Use one `useForm` per form and declare every field (A)

Inertia only tracks and resets fields it knows about. Declare every field up front, including arrays and files, with its initial value.

Bad:

```js
const form = useForm({});
form.title = 'Draft'; // not tracked by reset() or isDirty
```

Good:

```js
const form = useForm({
    title: '',
    quantity: 1,
    tags: [],
    attachments: [],
});
```

## Submit through the form and the project's URL convention (A)

Submit with `form.post`, `form.put`, `form.patch`, or `form.delete`. Build the URL the same way the rest of the project does: a route helper such as Ziggy's `route()`, Wayfinder's generated functions, or literal paths. Check existing forms first and never mix two conventions.

Bad:

```js
await fetch('/products', { method: 'POST', body: JSON.stringify(form.data()) });
```

Good, in a project that uses literal paths:

```js
form.post('/products');
```

Good, in a project that uses Ziggy:

```js
form.post(route('products.store'));
```

## Match error keys to the backend validation keys (A)

`form.errors` is keyed by the validation key the backend returned, including dot notation for arrays (`items.0.name`, `attachments.1`). Read the error with the same key, so the message lands next to the right field.

```vue
<input v-model="form.items[index].name" />
<p v-if="form.errors[`items.${index}.name`]">{{ form.errors[`items.${index}.name`] }}</p>
```

## Use `form.processing` as the only loading flag (A)

`form.processing` is true while the request is in flight. Use it to disable the submit button, so a slow connection cannot cause a double submission. A separate `isSaving` ref duplicates it and drifts.

```vue
<button type="submit" :disabled="form.processing">Save</button>
```

## Clear an error when the user edits its field (B)

An error that stays after the user fixed the value is misleading. Call `form.clearErrors('field')` on input, or clear all errors before resubmitting.

## Reset only on purpose (A)

`form.reset()` restores initial values. Call it when the user cancels or after a successful save that keeps the user on the form. Never call it after a failed save: the user would lose what they typed.

## Reshape data with `transform` (B)

When the payload differs from the form's shape (trimmed strings, numbers instead of strings, a removed helper field), use `form.transform()` before submitting instead of building a second object by hand.

```js
form.transform((data) => ({ ...data, amount: Number(data.amount) })).post('/payments');
```

## Use callbacks for side effects (B)

Use `onSuccess`, `onError`, and `onFinish` in the submit options for side effects such as closing a panel or moving focus. Do not watch `form.wasSuccessful` or `form.recentlySuccessful` to trigger them.

```js
form.post('/comments', {
    preserveScroll: true,
    onSuccess: () => form.reset('body'),
});
```

## Preserve scroll when the page stays the same (B)

Use `preserveScroll: true` when the save redirects back to the same page and the user should keep their position, for example after adding a comment at the bottom of a list.

## Send files through the form (B)

Put `File` objects in the form data. Inertia switches to `multipart/form-data` automatically. Use `form.progress` when the upload can take long enough for the user to notice. Some backends need method spoofing (`_method: 'put'` with `form.post`) to accept files on updates; check how the project already handles it.
