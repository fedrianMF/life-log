---
name: web-accessibility-forms
description: "Apply this skill whenever building, reviewing, or refactoring user-facing HTML in any framework (Vue, Blade, React, plain HTML): buttons versus links, labels and accessible names, ARIA attributes, icon-only controls, focus and keyboard behavior, menus, dialogs and modals, error messages, delete confirmations, and the usability of forms on phones (field count, defaults, input types, mobile keyboards, file and photo uploads, save feedback). Use it for any new form or interactive control, even when the request does not mention accessibility. Does not cover visual styling, contrast tokens, or tap-target CSS (use css-styling) or Vue component structure (use vue-best-practices)."
license: MIT
---

# Web accessibility and forms

Best practices for interfaces that everyone can use, with a keyboard, a screen reader, or one thumb on a phone, organized as an index of rule files. Each rule file says what to do and why. The rules follow WCAG 2.2, the WAI-ARIA Authoring Practices, and MDN.

## Consistency first

Before applying any rule, check what the project already has: shared field, menu, or dialog components, an icon component, a focus style, and how errors are shown. Reuse them. An accessible shared component used everywhere is better than a better one-off.

These rules are defaults for when no pattern exists yet. The project's own rules file, if it has one, sets the concrete values (UI language, time target for frequent forms, minimum target size) and wins over this skill.

## How to apply

1. Identify every interactive element the change adds or alters.
2. Map each concern to the rule index and read those rule files before editing.
3. Prefer a native HTML element over ARIA every time one does the job.
4. For forms the user fills often, read `rules/mobile-forms.md` and count the taps for the most common case before and after the change.
5. Check the change with the keyboard only (Tab, Shift+Tab, Enter, Space, Escape) and at the narrowest phone width the project targets. If you cannot check it, say so.
6. Run the project's format, lint, build, and test commands.

## Rule index

| Concern | Read |
| --- | --- |
| Buttons vs links, labels, accessible names, ARIA state, icons | [`rules/semantics-and-names.md`](rules/semantics-and-names.md) |
| Focus, keyboard, menus, dialogs | [`rules/keyboard-and-focus.md`](rules/keyboard-and-focus.md) |
| Error messages and status text | [`rules/errors-and-status.md`](rules/errors-and-status.md) |
| Confirming destructive actions | [`rules/destructive-actions.md`](rules/destructive-actions.md) |
| Fast forms on phones, input types, uploads, save feedback | [`rules/mobile-forms.md`](rules/mobile-forms.md) |
| Target size, contrast, and focus-ring styling | the `css-styling` skill |

## Decision rules

- Native elements first; ARIA only when no native element does the job. A wrong `role` is worse than none.
- Every control has an accessible name, and every state is available as text, not only as color or an icon.
- Every action works with the keyboard, and focus is always visible.
- A frequent form asks for the minimum, defaults the rest, and never loses what the user typed.
