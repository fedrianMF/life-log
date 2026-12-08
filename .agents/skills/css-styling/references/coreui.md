# CoreUI Free (v5) reference

Read this file when the project uses CoreUI Free through `@coreui/coreui`. Verify details against the CoreUI documentation for the installed version.

## How the project may use CoreUI

CoreUI can be used three ways. Find out which one the project uses and stay inside it:

- **CSS only:** CoreUI classes and `--cui-*` variables, with behavior (dropdowns, modals, sidebars) written in the app's own framework, for example Vue state. Do not add `data-coreui-*` attributes or call the JavaScript plugins (`coreui.Dropdown`, `coreui.Modal`).
- **CSS plus CoreUI's JavaScript plugins:** behavior through `data-coreui-*` attributes.
- **A component library** such as `@coreui/vue`.

Mixing them makes two systems fight over the same element. Do not add another CSS framework next to CoreUI either.

## Semantic variables

CoreUI exposes Bootstrap-style variables with the `--cui-` prefix. Use them by role:

| Role | Variable |
| --- | --- |
| Body text | `--cui-body-color` |
| Page and surface background | `--cui-body-bg` |
| Secondary text | `--cui-secondary-color` |
| Tertiary surface | `--cui-tertiary-bg` |
| Borders | `--cui-border-color`, `--cui-border-width`, `--cui-border-radius` |
| Accent | `--cui-primary` |
| Destructive and error | `--cui-danger` |
| Focus ring | `--cui-focus-ring-color`, `--cui-focus-ring-width` |

Override a brand color by redefining the variable on `:root` in the project's global stylesheet, not by editing CoreUI files.

## Theming

- CoreUI color modes use the `data-coreui-theme` attribute, with `light` or `dark`, on `<html>` (or on a single element to theme only that subtree).
- Theme-specific project tokens use the matching selector:

```css
:root {
    --app-category-travel-bg: #d8f1ff;
}

[data-coreui-theme='dark'] {
    --app-category-travel-bg: #073a52;
}
```

- Use `color-mix()` on `--cui-*` variables for tints, instead of new `rgba()` values.

## Utilities

CoreUI ships Bootstrap-style utilities: spacing (`p-3`, `gap-2`, `mb-0`), display and flex (`d-flex`, `align-items-center`, `d-none d-lg-block`), text (`text-body-secondary`, `fw-semibold`, `small`), and borders (`border`, `rounded`). Use them before writing custom CSS.

## Breakpoints

CoreUI uses Bootstrap's breakpoints: `sm` 576px, `md` 768px, `lg` 992px, `xl` 1200px, `xxl` 1400px. Use the same values in JavaScript `matchMedia` calls.

## Layout shell

The CoreUI admin layout is a `sidebar` (with `sidebar-header`, `sidebar-nav`, `sidebar-footer`) next to a `wrapper` that holds the `header`, the `body`, and the `footer`. When the project builds the shell without CoreUI's JavaScript, toggle the sidebar's `show` and `hide` classes and the backdrop from component state, and close it with Escape.

## Icons

`@coreui/icons` exports icons as arrays of SVG data. Import named icons from the package root, import only the ones the app renders, and render them through one shared icon component.
