# Extraction

## When to extract (A)

- Extract a block that appears two or more times with the same structure and the same meaning. Wait for a third use if the two copies differ in small ways that might grow apart.
- Extract a block that has a domain name the team already uses, even with one use, when it makes the page's intent clearer.
- Do not extract a block only because it is long. Long markup that reads linearly is fine.

## Where a component lives (A)

- Keep components grouped by domain, in a folder per domain. Use the folder convention the project already has.
- Keep generic UI shared across domains in a shared folder. Move a component there only when a second domain uses it. Move it; do not copy it.
- Keep layout pieces (header, sidebar, footer) in a layout folder.
- Wrap icons in one shared icon component. Do not create a wrapper per icon.

## Composables (B)

- Put reusable logic without markup in a `composables` folder, named `useSomething`.
- A composable owns state and behavior: focus handling, breakpoint state, form helpers. It does not return markup.
- Do not wrap a form helper in a composable unless the same setup repeats across pages.

## Do not (A)

- Do not create a component whose only job is to forward `class` and `attrs` to one element.
- Do not create a form generator that takes a list of field definitions and renders them. Write the fields in the page or the form component.
- Do not split a component because it has grown past a line count. Split it when it mixes two responsibilities.
- Do not hide a `v-if` branch inside a component that the parent cannot see. Pass what varies as props or slots.

## Naming (B)

- Name a component after what it represents, such as a field, a list row, or a picker.
- Avoid names that describe the look (`BlueCard`, `BigButton`) or the mechanism (`Wrapper`, `Container`, `Box`).
- Avoid the suffix `Component` and the prefix `Base`.
