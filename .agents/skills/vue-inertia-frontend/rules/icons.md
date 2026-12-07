# Icons

Render every icon through one shared icon component that wraps the project's icon package. If the project has no such component, create one before the first icon is used.

## Rendering

- Pass the icon name to the shared component through its props. Set a size only when the design needs one other than the default.
- Icons are decorative by default. The shared icon component sets `aria-hidden="true"` and `focusable="false"` on the SVG. Keep both.
- When an icon is the only content of a control, the control needs the accessible name: `aria-label` on the button, or visible text. The icon never carries the name.
- Do not write inline `<svg>` markup in pages or components.

## Importing

- Import named icons from the package root, not from deep paths. Import only the icons the module renders.
- Keep the imports in the shared component, so pages never import the icon package directly.
- Verify that the production build keeps the bundle small after adding a new icon import.

## Choosing icons

- Use one icon for one meaning. Do not reuse an icon for an unrelated action.
- Pair an icon with a text label when the meaning is not obvious. Icon-only controls are acceptable only for familiar actions, such as close or menu, and they still need `aria-label`.
