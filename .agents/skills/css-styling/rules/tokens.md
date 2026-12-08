# Design tokens and colors

## Use tokens, not literal values

A literal color does not follow the theme and has to be found and changed by hand later. Every color, radius, border width, and shadow comes from a token: a variable from the CSS framework or a project token defined once on `:root`.

Bad:

```css
.empty-state {
    color: #6b7280;
    border: 1px solid #e5e7eb;
}
```

Good (using framework variables; names depend on the framework):

```css
.empty-state {
    color: var(--app-secondary-color);
    border: var(--app-border-width) solid var(--app-border-color);
}
```

## Use the semantic token for the role

Pick the token by what the color does (body text, surface, secondary text, border, accent, danger, focus ring), not by how it looks. Semantic tokens change correctly with the theme; a token chosen by appearance does not.

## Make tints from tokens

Create lighter or transparent variants with `color-mix()` from an existing token instead of writing a new `rgba()` value.

```css
.badge-soft {
    background-color: color-mix(in srgb, var(--app-primary) 15%, transparent);
}
```

## Define project tokens only when they earn their place

Define a project token when the same value appears in more than one place, or when it carries a domain meaning. Define it once on `:root`, with the project's prefix, and name it by role.

Bad: `--app-light-blue`, `--blue2`.

Good: `--app-status-active-bg`, `--app-category-travel-fg`.

## Give domain categories their own tokens

When the domain has categories that users must recognize at a glance (statuses, types, priorities), give each one a foreground and a background token, with a dark-mode value defined in the same change (see `dark-mode.md`).

Never convey a category only by color. Pair it with an icon and a text label (WCAG SC 1.4.1).

## Check contrast in both themes

Each text and background pair needs at least 4.5:1 for normal text and 3:1 for large text (24px, or 18.66px bold) and for UI components and focus indicators (WCAG SC 1.4.3 and 1.4.11). Check the light and the dark value of every new pair.
