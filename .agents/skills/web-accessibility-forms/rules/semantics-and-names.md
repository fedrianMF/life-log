# Semantics and accessible names

## Use buttons for actions and links for navigation

A `<button>` is focusable, activates with Enter and Space, and is announced as a button. A `<div>` with a click handler is none of that. A link goes somewhere; a button does something.

Bad:

```html
<div class="action" onclick="save()">Save</div>
<a href="#" onclick="openMenu()">Menu</a>
```

Good:

```html
<button type="button" class="action">Save</button>
<a href="/settings">Settings</a>
```

## Set `type="button"` on buttons that do not submit

A `<button>` inside a form defaults to `type="submit"`. Without `type="button"`, a "Remove" or "Show more" button submits the form.

## Use landmarks

Wrap regions in `<header>`, `<nav>`, `<main>`, and `<footer>`, with one `<main>` per page. Screen reader users jump between landmarks. Give a second `<nav>` an `aria-label` so the two can be told apart.

## Give every control an accessible name

The name comes from visible text, a `<label for>`, `aria-label`, or `aria-labelledby`. A placeholder is not a label: it disappears when the user types and is often read inconsistently.

Bad:

```html
<input type="email" placeholder="Email" />
```

Good:

```html
<label for="email">Email</label>
<input id="email" type="email" autocomplete="email" />
```

## Name icon-only controls on the control, not the icon

Icons are decorative: the shared icon component sets `aria-hidden="true"` and `focusable="false"` on the SVG. When a control contains only an icon, the control carries the name with `aria-label`. Use icon-only controls only for familiar actions (close, menu, search); pair other icons with visible text.

```html
<button type="button" class="btn" aria-label="Close menu">
    <svg aria-hidden="true" focusable="false">...</svg>
</button>
```

Use one icon per meaning across the app, and render all icons through one shared component instead of inline `<svg>` in pages.

## Expose state with ARIA attributes

- `aria-expanded` on a control that shows or hides a panel, with `aria-controls` pointing to the panel's `id`.
- `aria-current="page"` on the navigation item for the current page.
- `aria-pressed` on a toggle button.
- `aria-invalid="true"` on an input with an error (see `errors-and-status.md`).

```html
<button type="button" aria-expanded="false" aria-controls="user-menu">Account</button>
<ul id="user-menu" hidden>...</ul>
```

## Write the interface in one language

Write all UI text in the language the project sets, and set `lang` on `<html>` to match.
