# Naming, selectors, and where styles live

## Where styles live (Vue best practice)

- Global CSS holds only what applies everywhere: tokens on `:root`, base element resets, CoreUI overrides, and utilities.
- Component-specific styles go in `<style scoped>` inside the `.vue` file. Scoped styles stop a rule from leaking into other components.
- Do not style a component from a global file when a scoped block can do it.
- Use `:deep()` only when you must reach a child component's inner element. Keep the depth to one level.

## Class names

- Use BEM: `block`, `block__element`, `block--modifier`. Example: `timeline-row`, `timeline-row__heading`, `timeline-row--compact`.
- Use lowercase words separated by hyphens inside each part of the name.
- Use a modifier class for state variants, not a new block. Use `is-` or `has-` prefixes for states that come from JavaScript, such as `is-active` or `has-errors`.
- Name a class for its role, not its look. `empty-state`, not `grey-box`.
- Use CoreUI utility classes (`d-flex`, `gap-2`, `text-body-secondary`) for spacing, display, and text where they fit. Write a custom rule only when no utility does the job.

## Specificity

- Keep every selector to one class. Avoid IDs, tag names, and chained selectors for styling.
- Do not use `!important`. If a CoreUI rule must be overridden, raise the specificity with the component's block class, not with `!important`.
- Use `:where()` for resets and base rules so that a component rule can override them without a fight.
- Avoid nesting deeper than one level in a scoped block.

## Duplication

- Put a repeated value into a token or into one shared class. Do not repeat the same declaration block in several selectors.
- When two rules need the same declarations, extract a utility class. Do not copy the block.

## Layers (optional)

- When the global file grows, group base, components, and utilities with `@layer` so the order does not depend on the file's position.
