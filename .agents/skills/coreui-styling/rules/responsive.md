# Responsive layout, safe areas, and motion

## Mobile first

- Write base styles for a 375px-wide phone. Add desktop styles with `min-width` media queries.
- Do not write `max-width` queries for phone layouts.
- Use the CoreUI and Bootstrap breakpoint values (`lg` is 992px). Use the same values in CSS and in JavaScript `matchMedia` calls.
- Use responsive utility classes (`d-none d-lg-block`) for simple show and hide. Use a media query for layout changes.

## Layout

- Use `display: flex` or `display: grid` with `gap` for spacing between siblings. Avoid margin-based spacing between siblings.
- Use `min-width: 0` on flex children that hold text that must truncate.
- Use `clamp()` for values that scale with the viewport, such as padding for an empty state.
- Keep fixed-width panels inside the viewport with `min()`, for example `min(19rem, 100vw - 2rem)`.
- Use logical properties (`margin-inline`, `padding-block`, `inset-inline-start`) in new rules. They keep the layout correct if a right-to-left language is added later.

## Safe areas and fixed elements

- Fixed elements at the bottom of the screen include `env(safe-area-inset-bottom)` in their padding or offset, so they stay clear of the phone's home indicator.
- Content that sits under a fixed bottom bar needs bottom padding of the same height, plus the safe area.
- Prefer `dvh` over `vh` for full-height elements on mobile, because `vh` ignores the browser toolbar.

## Motion

- Wrap every animation and transition in `@media (prefers-reduced-motion: no-preference)`, or disable it in a `prefers-reduced-motion: reduce` block.
- Do not animate layout properties (`width`, `height`, `top`). Animate `transform` and `opacity`.
- Keep capture flows free of decorative motion. Motion must not delay the next action.
