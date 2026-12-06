---
name: coreui-styling
description: "Apply this skill whenever writing, reviewing, or refactoring CSS and visual styling. This includes global and component styles, CoreUI Free classes and CSS variables (--cui-*), color and theme tokens, dark mode via data-coreui-theme, class naming, responsive layout, safe-area insets, reduced motion, and touch target sizing. Triggers for any style change in resources/css/ or a Vue <style> block, and for any new class in a template. Does not cover Vue component logic or Inertia behavior; use the vue-inertia-frontend skill for those."
license: MIT
---

# CoreUI styling

These rules follow CSS best practice (low specificity, design tokens, logical and responsive layout, reduced-motion support) and the CoreUI Free v5 documentation. Where the project sets a stricter rule, the project rule is listed below and wins.

## Project constraints (from AGENTS.md)

- CoreUI Free, used through its CSS only. Do not add `@coreui/vue`, Tailwind, or another CSS framework.
- Mobile first. Every tap target is at least 44px.
- Dark mode must work everywhere. The theme is set on `<html>` with `data-coreui-theme`.

## Rule files

Read the rule file that matches the task. Read all of them when reviewing a whole page.

- `rules/tokens.md`: design tokens, colors, and when a fixed value is allowed.
- `rules/naming-and-structure.md`: class names, selectors, specificity, and where styles live.
- `rules/responsive.md`: breakpoints, layout, safe areas, and motion.
- `rules/touch-targets.md`: the 44px minimum and how to meet it.
- `rules/dark-mode.md`: how the theme is applied and how to keep both themes correct.

## Verification

Run these before finishing:

```bash
npm run format:check
npm run build
```

Check the change at 375px wide and at desktop width, in light and dark mode. If you cannot check visually, say so in the summary.
