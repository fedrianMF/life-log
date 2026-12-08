# Links and navigation

## Use `Link` for internal navigation (A)

A plain `<a>` to an internal page triggers a full page reload, losing persistent layout state and downloading everything again. Use Inertia's `Link`. Keep `<a>` for external URLs, downloads, and routes that must leave the Inertia app, such as an OAuth redirect.

Bad:

```vue
<a href="/settings">Settings</a>
```

Good:

```vue
<Link href="/settings">Settings</Link>
<a href="https://example.com/help" target="_blank" rel="noopener">Help</a>
```

## Make POST links real buttons (A)

Logout and other non-GET actions that are not forms use `Link` with a `method` and `as="button"`. A link that changes state on GET can be triggered by prefetching, crawlers, or a middle click.

```vue
<Link href="/logout" method="post" as="button" type="button">Log out</Link>
```

## Build URLs one way only (A)

Use the URL convention the project already has: a route helper (Ziggy, Wayfinder) or literal paths. Do not add a route helper package to a project that uses literal paths, or the other way round, without agreement.

## Mark the current item (A)

Set `aria-current="page"` on the navigation item for the current page, so screen readers announce it. Set it to `undefined`, not `false`, when inactive, so the attribute is omitted.

```vue
<Link :href="item.href" :aria-current="isCurrent(item) ? 'page' : undefined">
    {{ item.label }}
</Link>
```

Derive "current" from the URL (`usePage().url`) or from a prop the server sends, not from a hard-coded page name.

## Prefetch only likely next pages (C)

`prefetch` makes the next visit instant but spends requests. Use it on links the user very probably opens next (the main navigation, the next step of a flow), not on every link in a list.

## Use router visits for navigation that is not a link (B)

When code must navigate (after a keyboard shortcut, from a select), use `router.visit()` or `router.get()`, not `window.location`. Use `replace: true` when the visit must not add a step to the browser history.
