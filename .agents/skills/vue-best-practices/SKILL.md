---
name: vue-best-practices
description: "Apply this skill whenever writing, reviewing, or refactoring Vue 3 code: .vue single-file components, pages, layouts, composables, props, emits, slots, v-model, refs, computed values, watchers, lifecycle hooks, and template directives such as v-for and v-if. Also use it when deciding whether to extract, split, or merge components or composables, when a page grows too large, or when reviewing a Vue diff for over-abstraction. Works for any Vue 3 project, with or without Inertia. Does not cover Inertia forms and navigation (use inertia-vue-best-practices), CSS (use css-styling), or accessibility and form UX (use web-accessibility-forms)."
license: MIT
---

# Vue best practices

Best practices for Vue 3 with `<script setup>` and the Composition API, organized as an index of rule files. Each rule file says what to do and why. The rules follow the official Vue style guide (priority A: essential, B: strongly recommended, C: recommended).

## Consistency first

Before applying any rule, check what the project already does. Look at sibling components, the folder structure, and how existing components declare props, emit events, and share logic. If the project has a pattern, follow it, even when another one would be better in theory. Two ways of doing the same thing cost more than one imperfect way.

These rules are defaults for when no pattern exists yet. The project's own rules file, if it has one, wins over this skill.

## How to apply

1. Read the files you will change and their nearest siblings to learn the existing patterns.
2. Map each concern of the task to the rule index below and read those rule files before editing. Skip unrelated ones.
3. Make the smallest coherent change. Reuse existing components and composables before creating new ones.
4. When the change adds a component, run through `rules/extraction.md` first. Every new component must justify its cost.
5. Run the project's format, lint, build, and test commands. If one cannot run, say so instead of claiming it passed.
6. Re-read the diff against every rule file you used.

## Rule index

| Concern | Read |
| --- | --- |
| Component names, file order, template directives | [`rules/components.md`](rules/components.md) |
| Props, emits, `v-model`, slots, generated ids | [`rules/component-api.md`](rules/component-api.md) |
| `ref`, `computed`, watchers, lifecycle, browser APIs | [`rules/reactivity.md`](rules/reactivity.md) |
| Whether to extract a component or composable, and where it lives | [`rules/extraction.md`](rules/extraction.md) |
| What belongs in a page and what belongs in a layout | [`rules/layouts-and-pages.md`](rules/layouts-and-pages.md) |
| Inertia forms, links, shared props, persistent layouts | the `inertia-vue-best-practices` skill |
| Styles, tokens, theming, responsive layout | the `css-styling` skill |
| Semantics, focus, keyboard, form usability | the `web-accessibility-forms` skill |

## Decision rules

- Prefer the platform and the framework (native elements, `computed`, `v-model`) over new helpers or dependencies.
- Extract a component to make the page easier to read or to remove real duplication, never only to make a file shorter.
- Keep data flowing down through props and intent flowing up through events. A child never reaches into its parent or a sibling.
- Name things after what they represent, not after how they look.
