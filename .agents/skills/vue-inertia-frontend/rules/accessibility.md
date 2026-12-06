# Accessibility

Source: WCAG 2.2, WAI-ARIA Authoring Practices, and MDN. The project sets a stricter target size than WCAG AA.

## Native elements first

- Use `<button>` for actions and `<a>` or `Link` for navigation. Do not put click handlers on `<div>` or `<span>`.
- Set `type="button"` on every button that does not submit a form.
- Use ARIA only when no native element does the job. A wrong `role` is worse than none.

## Names and state

- Every control has an accessible name: visible text, `<label for>`, `aria-label`, or `aria-labelledby`.
- Placeholders are not labels.
- Use `aria-expanded` on a control that shows or hides a panel, and `aria-controls` with the panel's `id`.
- Use `aria-current="page"` on the current navigation link.
- Use `aria-invalid="true"` and `aria-describedby` on an input that has an error, pointing at the error text.

## Keyboard and focus

- Every interactive element is reachable and operable with the keyboard, in logical order.
- Do not remove focus outlines without a visible replacement. Use `:focus-visible` for the style.
- Close menus and panels on `Escape`, and return focus to the control that opened them.
- Do not trap focus outside dialogs and menus that are open.

## Target size

- The project requires at least 44 by 44 CSS pixels for every tap target (AGENTS.md). This is stricter than WCAG 2.2 AA (24 by 24, SC 2.5.8) and matches the AAA criterion (SC 2.5.5).
- Keep at least 8px between adjacent targets.
- Style rules for this are in the `coreui-styling` skill.

## Destructive actions

- Do not delete on the first click. Show a clear confirmation step that names what will be deleted.
- Use a button label that states the action, such as "Delete entry", not "OK".

## Language

- All UI text is in English (AGENTS.md).
- Keep status messages as text. Do not convey status by color or icon alone (WCAG SC 1.4.1).
