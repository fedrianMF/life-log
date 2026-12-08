# Where styles live, naming, and specificity

## Keep global CSS global

The global stylesheet holds only what applies everywhere: tokens on `:root`, base element rules, framework overrides, and shared utilities. A rule used by one component lives in that component's scoped `<style>` block, so it cannot leak into other components and is deleted with the component.

Bad: `.invoice-total { ... }` in the global stylesheet, used by one component.

Good:

```vue
<style scoped>
.invoice-total {
    font-weight: 600;
}
</style>
```

Use `:deep()` only when you must reach a child component's inner element, and keep it to one level.

## Use utilities before custom rules

Use the framework's utility classes for spacing, display, flex, and text (for example `d-flex gap-2 text-body-secondary`). Write a custom rule only when no utility does the job. Custom CSS is code to maintain; utilities are already maintained.

## Name classes with BEM and by role

Use `block`, `block__element`, `block--modifier`, with lowercase hyphenated words. Name the class after its role, not its look.

Bad: `.grey-box`, `.bigText`, `.card2`.

Good: `.empty-state`, `.timeline-row__heading`, `.timeline-row--compact`.

Use a modifier class for a variant, not a new block. Use `is-` or `has-` prefixes for states set by JavaScript, such as `is-active` or `has-errors`.

## Keep specificity low

One class per selector keeps every rule easy to override. Avoid IDs, tag selectors, and chained classes for styling, and keep nesting to one level.

Bad:

```css
#sidebar ul li a.active {
    color: var(--app-primary) !important;
}
```

Good:

```css
.sidebar-link.is-active {
    color: var(--app-primary);
}
```

Never use `!important`. To beat a framework rule, use the component's block class to raise specificity. Use `:where()` for base rules and resets, so component rules can override them easily.

## Do not repeat declaration blocks

When two selectors need the same declarations, put the value in a token or extract one shared class. Copied blocks drift apart.

## Group a growing global file with layers

When the global stylesheet grows, group base rules, components, and utilities with `@layer`, so their order no longer depends on their position in the file.
