# Touch targets

Project rule (AGENTS.md): every tap target is at least 44 by 44 CSS pixels. WCAG 2.2 AA requires 24 by 24 (SC 2.5.8). The project uses the stricter 44px value (matching SC 2.5.5, AAA).

## What counts as a target

- Buttons, links, form controls, toggles, menu items, icon buttons, and any element with a click or tap handler.
- The hit area counts, not only the visible shape. Use padding on the element to enlarge the hit area when the visible icon is smaller.

## How to meet it

- Give the element a minimum size: `min-width: var(--ll-tap-size); min-height: var(--ll-tap-size);`, where `--ll-tap-size` is 44px (`2.75rem`) at the default root size.
- Center the content with `display: inline-flex; align-items: center; justify-content: center;`.
- For rows and list items, set a `min-height` on the row.
- For form controls, set `min-height: 2.75rem` on the control.

## Avoiding repetition

- Define the minimum size once, as the token `--ll-tap-size: 2.75rem` on `:root`. Use `min-height: var(--ll-tap-size)` and `min-width: var(--ll-tap-size)` in every rule that needs it.
- Do not repeat the same `min-height` in several selectors. Add the shared class to the element instead.

## Spacing between targets

- Keep at least 8px between adjacent targets. Use `gap` in the parent to create the space.
- Do not let two hit areas overlap. Check the padding of each target.

## Checking

- In browser device mode at 375px, measure each new target. Its hit area must be at least 44 by 44 CSS pixels.
- Tab through the element with the keyboard and confirm the focus ring is visible.
