# Layouts and pages

## Pages (A)

- A page composes components, receives its data as props, and owns the page-specific copy and links.
- A page does not repeat markup that already has a component.
- A page can contain a block of markup used once, such as a heading and a short paragraph.

## Layouts (A)

- A layout is a frame: background, container, brand, and a slot. It does not know which page is rendered.
- Do not read the current page name inside a layout to change its content. That couples the layout to every page.
- If a page needs extra content in the frame, put that content in the page. If the frame needs a place for it, expose a named slot that the page fills.

Wrong:

```vue
<!-- Layout -->
<p v-if="page.component === 'Pricing'">Ask about the enterprise plan</p>
```

Right: the text lives in the Pricing page, and the layout only renders its default slot.

## Persistent layouts with Inertia (A)

Only applies when the project uses Inertia.

- Pages declare their layout with `defineOptions({ layout: SomeLayout })`. Inertia renders the page inside the layout's default slot.
- A persistent layout keeps its state across visits. Do not store page-specific state in it.
- Layouts do not receive named slots from the page through this mechanism. Keep page content in the default slot, or have the page wrap the layout explicitly when it needs a named slot.

## Page structure (B)

Top to bottom: document head, heading, primary content, secondary actions, footer text. A reader should understand the page from its template alone.

## Visual-only controls (B)

- A control that is shown but must not act goes inside a disabled `<fieldset>` and must not submit.
- Add a comment at the fieldset that says why it is disabled, so the next reader does not enable it by mistake.
