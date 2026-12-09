---
name: inertia-vue-best-practices
description: "Apply this skill whenever writing, reviewing, or refactoring the Inertia layer of a Laravel + Inertia + Vue application: forms with useForm (validation errors, processing state, reset, transform, file uploads), form submission URLs, Link and router navigation, logout and other POST links, active navigation state, shared props through usePage, flash messages, persistent layouts with defineOptions, and dates or timezones sent by the server. Use it for any Inertia page or form change, even when the request only says 'page' or 'form'. Does not cover general Vue component design (use vue-best-practices), CSS (use css-styling), or accessibility and form UX (use web-accessibility-forms)."
license: MIT
---

# Inertia + Vue best practices

Best practices for the Inertia layer between a Laravel backend and Vue pages, organized as an index of rule files. Each rule file says what to do and why. The rules follow the Inertia.js documentation for the Vue adapter.

## Consistency first

Before applying any rule, check what the project already does: how forms submit, how URLs are built, how pages declare layouts, and which props are shared. Follow the existing pattern. Never introduce a second way of building URLs or submitting forms next to the one the project uses.

These rules are defaults for when no pattern exists yet. The project's own rules file, if it has one, wins over this skill.

## How to apply

1. Check the installed `@inertiajs/vue3` major version in `package.json`. Method names and options change between majors, so verify version-sensitive details in the documentation for that version (with a docs tool such as `search-docs` when the project has one).
2. Read the page, its layout, and the controller that renders it, so you know which props the server sends.
3. Map each concern to the rule index below and read those rule files before editing.
4. Keep data loading on the server. The page receives props; it does not fetch them again.
5. Run the project's format, lint, build, and test commands, including the feature test of the controller behind the page. If one cannot run, say so.
6. Re-read the diff against every rule file you used.

## Rule index

| Concern | Read |
| --- | --- |
| `useForm`, errors, processing, reset, transform, uploads | [`rules/forms.md`](rules/forms.md) |
| `Link`, router visits, URLs, POST links, active state | [`rules/navigation.md`](rules/navigation.md) |
| Shared props, flash messages, dates and timezones | [`rules/shared-data.md`](rules/shared-data.md) |
| Persistent layouts and page/layout boundaries | [`rules/layouts.md`](rules/layouts.md) |
| Component design, props, emits, extraction | the `vue-best-practices` skill |
| Field labels, error linking, mobile form usability | the `web-accessibility-forms` skill |

## Decision rules

- The server is the source of truth for data, validation, and authorization. The page renders what it receives.
- Submit forms through Inertia, never through `fetch` or `axios`, so validation errors, redirects, and flash messages work the same everywhere.
- Field names in the form match the backend validation keys exactly.
- Do not build an internal JSON API for the UI when an Inertia response can carry the data.
