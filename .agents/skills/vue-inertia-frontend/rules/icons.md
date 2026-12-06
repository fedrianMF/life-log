# Icons

Project rule (AGENTS.md): every icon renders through `resources/js/Components/Icon.vue`, which uses `@coreui/icons`.

## Rendering

- Pass the icon definition to `Icon` through its `icon` prop. Set `size` only when the design needs a size other than the default.
- Icons are decorative by default. `Icon.vue` sets `aria-hidden="true"` and `focusable="false"` on the SVG. Keep both.
- When an icon is the only content of a control, the control needs the accessible name: `aria-label` on the button, or visible text. The icon never carries the name.
- Do not write inline `<svg>` markup in pages or components.

## Importing

- Import named icons from the package root: `import { cilPlus } from '@coreui/icons';`. This is the only import style for the project.
- Import only the icons the file renders, in one import line per file.
- Verify that the production build keeps the bundle small, with `npm run build`, after adding a new icon import.

## Choosing icons

- Use one icon for one meaning. Do not reuse an icon for an unrelated action.
- Pair an icon with a text label when the meaning is not obvious. Icon-only controls are acceptable only for familiar actions, such as close or menu, and they still need `aria-label`.
