# Responsive layout, safe areas, and motion

## Write mobile first

Write the base styles for the narrowest phone width the project targets, then add wider layouts with `min-width` media queries. Mobile-first rules stay small, because phones get the simple layout and larger screens add to it.

Bad:

```css
.report-grid {
    grid-template-columns: repeat(3, 1fr);
}

@media (max-width: 991.98px) {
    .report-grid {
        grid-template-columns: 1fr;
    }
}
```

Good:

```css
.report-grid {
    display: grid;
    gap: 1rem;
}

@media (min-width: 992px) {
    .report-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}
```

## Use the framework's breakpoints everywhere

Use the same breakpoint values in CSS and in JavaScript `matchMedia` calls, taken from the CSS framework. A different number in one place creates a width where the two disagree. Use responsive utilities (such as `d-none d-lg-block`) for simple show and hide, and a media query for layout changes.

## Lay out with flex or grid and `gap`

Use `display: flex` or `display: grid` with `gap` for space between siblings, instead of margins on each child. Add `min-width: 0` to flex children whose text must truncate.

## Keep sizes inside the viewport

Use `clamp()` for values that scale with the viewport, and `min()` to keep fixed-width panels on screen, for example `inline-size: min(19rem, 100vw - 2rem)`.

## Use logical properties in new rules

Use `margin-inline`, `padding-block`, `inset-inline-start`, `inline-size`, and similar. They keep the layout correct if a right-to-left language is added later.

## Respect safe areas

Fixed elements at the bottom of the screen include `env(safe-area-inset-bottom)` in their padding, so they clear the phone's home indicator. Content under a fixed bottom bar gets bottom padding of the same height plus the safe area. Prefer `dvh` over `vh` for full-height elements, because `vh` ignores the mobile browser toolbar.

```css
.action-bar {
    position: fixed;
    inset-inline: 0;
    inset-block-end: 0;
    padding-block-end: calc(0.75rem + env(safe-area-inset-bottom));
}
```

## Respect reduced motion

Wrap animations and transitions in `@media (prefers-reduced-motion: no-preference)`, or turn them off in a `reduce` block. Animate `transform` and `opacity`, not layout properties such as `width`, `height`, or `top`. Keep frequent flows free of decorative motion: motion must never delay the user's next action.

```css
@media (prefers-reduced-motion: no-preference) {
    .panel {
        transition: transform 150ms ease-out;
    }
}
```
