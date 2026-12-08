# Layouts and pages

## A page composes; it does not repeat (A)

A page receives its data, arranges components, and owns its page-specific copy and links. It may contain a short block used once, such as a heading and a paragraph. It does not repeat markup that already has a component.

## A layout is a frame that does not know the page (A)

A layout provides the background, container, navigation, and a slot. If it reads the current page name to change its content, it becomes coupled to every page and breaks when one is renamed.

Bad:

```vue
<!-- AppLayout.vue -->
<p v-if="currentPage === 'Pricing'">Ask about the enterprise plan</p>
```

Good: the text lives in the Pricing page. If the frame needs a place for page content, the layout exposes a named slot and the page fills it.

```vue
<!-- AppLayout.vue -->
<header><slot name="actions" /></header>
<main><slot /></main>
```

## Keep page-specific state out of layouts (A)

State in a layout outlives the page that set it, especially when the router keeps the layout mounted between visits. Keep page state in the page. With Inertia, also read the persistent layout rules in the `inertia-vue-best-practices` skill.

## Order a page so its template explains it (B)

Top to bottom: document head, heading, primary content, secondary actions, footer text. A reader should understand the page from its template alone.

## Mark controls that are shown but must not act (B)

When a control is shown for layout or design purposes but must not act, put it inside a disabled `<fieldset>` so it cannot submit, and add a comment saying why. Otherwise the next reader may enable it by mistake.

```vue
<!-- Visual only: sign-in with email is not supported yet. -->
<fieldset disabled>
    <input type="email" placeholder="Email" />
</fieldset>
```
