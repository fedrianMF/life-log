# Frontend rules for Life Log

These are the project's decisions for `resources/js/` and `resources/css/`. The general Vue, CoreUI and componentization guidance lives in the skills `vue-inertia-frontend`, `vue-componentization` and `coreui-styling`. Read this file completely before creating or modifying frontend code. When a skill and this file disagree, this file wins.

## Priority

A common entry (a walk, a meal, an expense) must take **under 15 seconds on a phone**. Do not add steps to the capture flow for any reason that is not the entry itself.

## Stack

- Vue 3 single-file components with `<script setup>`. Composition API only.
- Inertia for every page. No internal JSON API for the UI.
- CoreUI Free through its CSS only (`@coreui/coreui`, already a dependency). Use the CSS classes and `--cui-*` variables.
- Do not add `@coreui/vue`, Tailwind or any other CSS framework or component library.
- Do not use CoreUI's JavaScript plugins (`data-coreui-*` attributes, the bundle's `coreui.Dropdown`, `coreui.Modal`, and so on). Build the behavior with Vue state and the same CSS classes.
- Icons only through `resources/js/Components/Icon.vue`, which uses `@coreui/icons`. Do not import `@coreui/icons` anywhere else.
- Do not add a dependency without asking.

## Language

- All UI text is in English, including labels, placeholders, errors and empty states.
- Code, comments and this documentation may be in Spanish or English; keep names in English.

## Layouts and pages

- `AppLayout` wraps the signed-in application: sidebar, header, body, footer.
- `GuestLayout` wraps the signed-out pages: a centered card with the brand above it.
- Pages declare their layout with `defineOptions({ layout: ... })`.
- A layout never reads the current page name. Content that belongs to one page lives in that page.

## Authentication

- Login is **Google only**. Sign-in goes through `/auth/google/redirect`.
- Other controls on the login page (email, password, remember me, other providers) may appear for layout purposes only. They sit inside a `<fieldset disabled>` with a comment saying why, and they never submit.
- Do not add a flow that stores or checks a password.

## Components

- Follow the `vue-componentization` skill for every extraction.
- Domain components live in `resources/js/Components/<Domain>/`, for example `Events/`, `Dashboard/`, `Auth/`.
- Layout pieces (sidebar, header, footer, breadcrumb, menus) live in `resources/js/Components/Layout/`.
- Shared UI used by more than one domain lives in `resources/js/Components/Ui/`, and only after a second domain uses it.
- Keep the page thin: it composes components and receives data from Inertia.

## Styling and responsive

- Mobile first. Design for 375px, then extend to tablet and desktop.
- Every interactive element has a touch target of at least 44px. The shared class `app-tap-target` gives that minimum.
- Dark mode works everywhere. The theme is set on `<html>` with `data-coreui-theme`.
- Respect `prefers-reduced-motion`.
- Keep styles in `resources/css/app.css` for shared tokens and shell rules. A component may use a scoped `<style>` block for rules that only it uses.
- The current visual reference is the CoreUI Free template in `Docs/coreui-free-bootstrap/`: dark sidebar, white header with a border, primary `#5046e5`. This is temporary. It will change in a later phase, so do not restyle beyond what a task asks for.
- `Docs/coreui-free-bootstrap/` is a local reference only. It is excluded from git. Copy classes and markup from it, never its heavy assets.

## Accessibility

- Use semantic elements: `button` for actions, `a` for navigation, `label` linked to every control, `nav` and `main` for regions.
- Every control has an accessible name. Icon-only controls get an `aria-label`.
- Focus is visible. Modals and menus move focus in, trap it while open, and close with Escape.
- Errors are linked to their field with `aria-describedby`.

## Forms and capture

- Use Inertia's `useForm` for every form. Show processing state and errors next to the field.
- Dates and times in the UI are formatted in `config('app.user_timezone')` as delivered by the backend. Do not compute the user's day in the browser.
- Keep the capture form short: the most common type (walk) must need the fewest taps.

## Verification

Before finishing a frontend task, run and report:

```bash
npm run format          # or npm run format:check to only check
npm run lint:css
npm run build
```

When the change affects a page's behavior, also run the closest PHP test with `php artisan test --compact --filter=ClassName`. If `php` is not on the PATH of your shell, say so; do not claim the tests passed.

Check the change at 375px and at desktop width, in light and dark mode, with the keyboard. If you cannot check it visually, say so in the summary.
