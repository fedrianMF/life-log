# Dark mode

## Let one owner set the theme on the root element

The user chooses light, dark, or auto, where auto follows the operating system's `prefers-color-scheme`. One piece of code (the theme switcher and an inline script in the document head, to avoid a flash) sets the theme on `<html>` using the CSS framework's mechanism, such as a `data-*-theme` attribute or a `dark` class. Components never set the theme themselves, and only the owner reads or writes the stored preference.

## Let tokens switch the colors

When styles use the framework's semantic variables, the theme switch is automatic. Do not write a separate dark value for a token that already changes with the theme.

## Define theme-specific tokens side by side

For a value that must differ by theme, define the light and dark values in the same place, so a reviewer sees both.

```css
:root {
    --app-category-travel-bg: #d8f1ff;
}

[data-theme='dark'] {
    --app-category-travel-bg: #073a52;
}
```

Use the selector that matches the project's theme mechanism (see the framework reference).

## Do not use `prefers-color-scheme` for app styles

A `@media (prefers-color-scheme: dark)` rule ignores the user's explicit choice in the app. Use it only in the code that resolves "auto" into light or dark.

## Check both themes

- Check every new visual in light and dark mode.
- Check text and control contrast in both themes (WCAG SC 1.4.3 and 1.4.11).
- Check that focus rings and selected states stay visible in dark mode.
- Test "auto" by changing the operating system's color scheme.
