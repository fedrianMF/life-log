# Touch targets

## Meet the project's minimum target size

WCAG 2.2 AA requires targets of at least 24 by 24 CSS pixels (SC 2.5.8). Mobile-first apps commonly use 44 by 44 (SC 2.5.5, AAA), which is easier to hit with a thumb. Use the minimum the project sets; if it sets none, prefer 44.

Targets include buttons, links, form controls, toggles, menu items, icon buttons, and any element with a click or tap handler. The hit area counts, not only the visible shape.

## Define the size once and reuse it

Define the minimum as one token on `:root` and one shared class, then use them. Repeating the same `min-height` in many selectors drifts the first time the value changes.

Bad:

```css
.menu-item { min-height: 44px; }
.icon-button { min-height: 44px; min-width: 44px; }
.chip { min-height: 44px; }
```

Good:

```css
:root {
    --app-tap-size: 2.75rem; /* 44px at the default root size */
}

.tap-target {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-inline-size: var(--app-tap-size);
    min-block-size: var(--app-tap-size);
}
```

Then add the class to the element: `<button type="button" class="btn tap-target" aria-label="Close">`.

## Enlarge the hit area with padding

When the visible icon is smaller than the minimum, keep the icon size and enlarge the element around it with padding or a minimum size. For rows and list items, set a minimum height on the row. For form controls, set a minimum height on the control.

## Space targets apart

Keep at least 8px between adjacent targets, using `gap` on the parent. Two hit areas must never overlap.

## Check it

In the browser's device mode at the narrowest phone width, measure each new target: its hit area meets the minimum. Tab to it with the keyboard and confirm the focus ring is visible.
