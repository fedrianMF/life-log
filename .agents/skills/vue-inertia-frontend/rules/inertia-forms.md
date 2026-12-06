# Inertia forms, links, and shared data

Source: Inertia.js Vue 3 documentation. Check method names against the installed `@inertiajs/vue3` version (package.json pins v3) with `search-docs` before relying on a detail.

## Forms with useForm

- Create one `useForm` per form and declare every field in it, including arrays and files.
- Submit with `form.post`, `form.put`, or `form.patch` and the route name from Laravel (`route('events.store')`). Do not build `fetch` calls for form submission.
- Read errors with `form.errors[field]`. Field names must match the Laravel validation keys, including dot notation for arrays such as `photos.0`.
- Use `form.processing` to disable the submit button. Do not add a separate loading flag.
- Use `form.hasErrors` to decide whether to show a summary.
- Call `form.clearErrors(field)` when the user edits the field that failed.
- Use `form.reset()` only when the form is cleared on purpose, not after an error.
- Use `form.transform()` to reshape data before sending, instead of building a second object by hand.
- Use `preserveScroll: true` in the submit options when the page stays the same after a save and the user should keep their position.

## Links and navigation

- Use `Link` for internal navigation. Use a plain `<a>` only for external URLs.
- Use `method="post"` and `as="button"` on `Link` for a POST action that is not a form, such as logout.
- Use `prefetch` on `Link` for paths the user is likely to open next, when it does not add noise.
- Mark the active item with `aria-current="page"`. Set the attribute to `undefined` when the item is not active, so it is omitted.

## Shared data

- Read shared props with `usePage()`. Read the user with `page.props.auth.user`.
- Do not fetch data again on the client when the server already sent it as a prop.
- Keep dates in UTC on the server. Format them in the frontend with the user's timezone from props. Do not depend on the browser's timezone.

## Errors and success

- Use `onSuccess` or `onError` callbacks for side effects such as closing a panel. Do not check `form.wasSuccessful` in a watcher.
