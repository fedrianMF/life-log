---
name: css-styling
description: "Apply this skill whenever writing, reviewing, or refactoring CSS or visual styling: global stylesheets, Vue or other component <style> blocks, new classes in templates, design tokens and CSS custom properties, colors and contrast, class naming and specificity, responsive and mobile-first layout, breakpoints, safe-area insets, dark mode and theme switching, animations and reduced motion, and touch-target sizing. Use it even for a one-line style tweak. Framework-specific guidance lives in references (CoreUI in references/coreui.md). Does not cover component logic (use vue-best-practices) or semantic HTML and focus behavior (use web-accessibility-forms)."
license: MIT
---

# CSS styling

Best practices for maintainable, themeable, mobile-first CSS, organized as an index of rule files. Each rule file says what to do and why. The rules follow modern CSS practice (low specificity, design tokens, logical properties, reduced-motion support) and WCAG 2.2 for contrast and target size.

## Consistency first

Before writing a rule, check what the project already has: its CSS framework, its global stylesheet, its token prefix, its class naming, and its breakpoints. Use an existing token, utility, or shared class before adding a new one. Follow the project's naming even when another scheme would be better in theory.

These rules are defaults for when no pattern exists yet. The project's own rules file, if it has one, sets the concrete values (token prefix, minimum target size, narrowest phone width, brand colors) and wins over this skill.

## How to apply

1. Find the project's CSS framework and read its reference file below, if there is one.
2. Read the global stylesheet to learn the existing tokens and shared classes.
3. Map each concern to the rule index and read those rule files before editing.
4. Write the smallest rule that works: a utility class first, then a scoped rule, then a global rule.
5. Run the project's format, CSS lint, and build commands. Check the change at the narrowest phone width the project targets and at desktop width, in light and dark mode. If you cannot check visually, say so.
6. Search the diff for literal colors (`#`, `rgb(`, `hsl(`); each new one must be a token definition.

## Rule index

| Concern | Read |
| --- | --- |
| Colors, tokens, contrast, category colors | [`rules/tokens.md`](rules/tokens.md) |
| Where styles live, class names, specificity, duplication | [`rules/naming-and-structure.md`](rules/naming-and-structure.md) |
| Breakpoints, layout, safe areas, motion | [`rules/responsive.md`](rules/responsive.md) |
| Light, dark, and auto themes | [`rules/dark-mode.md`](rules/dark-mode.md) |
| Minimum size and spacing of tap targets | [`rules/touch-targets.md`](rules/touch-targets.md) |
| CoreUI Free classes, variables, and theming | [`references/coreui.md`](references/coreui.md) |

## Decision rules

- Prefer the framework's utilities and variables over custom CSS.
- Every color comes from a token, so both themes stay correct.
- Keep selectors to one class and never use `!important`.
- Design for the phone first, then add rules for wider screens.
