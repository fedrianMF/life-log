# Dark mode

Source: CoreUI Free v5 color modes. The theme is set on the `<html>` element with the `data-coreui-theme` attribute, with values `light` or `dark`.

## How it works in the app

- The user chooses light, dark, or auto. Auto follows the operating system's `prefers-color-scheme`.
- The application sets `data-coreui-theme` on `<html>`. Components never set the theme themselves.
- The preference is stored in `localStorage`. Do not read or write that storage from a component that does not own the theme.

## Writing theme-aware styles

- Use CoreUI variables so the theme switch is automatic. Do not write a separate dark value for a token that already changes with the theme.
- For a value that must differ by theme, define it once with the attribute selector:

```css
:root {
    --ll-event-walk-bg: #d8f1ff;
}

[data-coreui-theme='dark'] {
    --ll-event-walk-bg: #073a52;
}
```

- Keep the light and dark value of each token in the same place, so a reviewer sees both.
- Do not use `@media (prefers-color-scheme: dark)` for app styles. It ignores the user's explicit choice.

## Checking

- Check each new visual in light and dark mode.
- Check text and interactive element contrast in both themes (WCAG SC 1.4.3 and 1.4.11).
- Check that focus rings and selected states remain visible in dark mode.
- Test the auto setting by changing the operating system's color scheme.
