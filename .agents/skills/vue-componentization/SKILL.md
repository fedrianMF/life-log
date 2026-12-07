---
name: vue-componentization
description: "Apply this skill whenever deciding whether to extract, split, or merge Vue components, composables, or layouts. This includes refactoring a large page into smaller pieces, creating a shared UI component, choosing props, emits, and slots, moving markup or state between a page, a layout, and a component, and reviewing a Vue diff for over-abstraction. Works for any Vue 3 project, with or without Inertia. Does not cover CSS rules or form submission flows; use the styling and form skills for those."
license: MIT
---

# Vue componentization

Extract a component when the extraction makes the page easier to read or removes real duplication. Do not extract to make files shorter. Every component adds a name, a props contract, and a place to look. Pay that cost only when it buys something.

## Rule files

Read the rule file that matches the task. Read all of them when refactoring a whole page.

- `rules/extraction.md`: when to extract, when not to, and where the component lives.
- `rules/component-api.md`: props, emits, slots, and two-way binding for every extracted component.
- `rules/layouts-and-pages.md`: what belongs in a page, what belongs in a layout, and how to avoid coupling a layout to a page.

## Decision order

When a block of markup could become a component, decide in this order and stop at the first answer that fits:

1. **Is it one element with classes?** Keep it inline. A class is already the component.
2. **Does it repeat?** One use is not a pattern. Two identical uses can wait. Three uses justify extraction.
3. **Does it have a domain name?** A block named after a domain concept belongs in its domain folder, even with one use.
4. **Is it generic UI shared across domains?** Put it in a shared UI folder only after a second domain uses it.
5. **Is it logic without markup?** Write a composable, not a component.

## Checklist before accepting an extraction

- The page still reads top to bottom without jumping into the child to understand it.
- The component has a small number of props that change its content. Boolean props that change the markup usually mean two components.
- Each prop is typed and required or defaulted. Each event is declared.
- No child reads the DOM of a sibling or reaches into its parent.
- The name describes what the thing is, not how it looks.
- A reviewer can point to the second or third use that justified it.

## When not to extract

- A one-off block with a single use and no domain name.
- A wrapper that only forwards classes and attributes to one element.
- A generic form builder that takes a schema and renders fields. Write the fields explicitly.
- A component whose props are mostly booleans that switch the template.
- A component that needs many props to render one use.

## Verification

Run the project's format check and build commands before finishing. The project's rules file lists them. Compare the page before and after the refactor at a narrow and a wide viewport. The output must be the same. If you cannot check visually, say so in the summary.
