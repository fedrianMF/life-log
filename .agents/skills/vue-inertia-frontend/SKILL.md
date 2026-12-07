---
name: vue-inertia-frontend
description: "Apply this skill whenever writing, reviewing, or refactoring Vue 3 and Inertia frontend code. This includes .vue components, pages, layouts, Inertia forms (useForm, validation errors, processing state), Inertia links and navigation, icons, accessibility (ARIA, focus, keyboard, touch targets), and mobile-first form flows. Triggers for changes to Vue components, pages, layouts, and for frontend verification. Does not cover CSS rules, tokens, or theming; use the coreui-styling skill for those."
license: MIT
---

# Vue and Inertia frontend

These rules follow the official Vue style guide, the Inertia documentation, and WCAG 2.2.

## Rule files

Read the rule file that matches the task. Read all of them when reviewing a whole page.

- `rules/components.md`: component structure, props, emits, and state.
- `rules/inertia-forms.md`: `useForm`, errors, submission state, links, and shared props.
- `rules/icons.md`: rendering and importing icons.
- `rules/accessibility.md`: semantic controls, names, focus, and keyboard behavior.
- `rules/capture-speed.md`: input and form patterns that keep common entries fast.

## Verification

Run these before finishing:

```bash
npm run format:check
npm run build
```

For behavior changes, also run the closest PHP test with `php artisan test --compact --filter=ClassName`. If a command cannot run here, say so in the summary.
