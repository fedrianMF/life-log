# Frontend rules for Life Log

These are this project's decisions and values for `resources/js/` and `resources/css/`. The generic practices live in the skills:

- `vue-best-practices`: components, props and events, reactivity, extraction, layouts and pages.
- `inertia-vue-best-practices`: forms, links, shared props, persistent layouts, dates.
- `css-styling`: tokens, naming, responsive, dark mode, touch targets (CoreUI details in its `references/coreui.md`).
- `web-accessibility-forms`: semantics, focus, errors, destructive actions, fast mobile forms.

Read this file completely before creating or modifying frontend code. When a skill and this file disagree, this file wins.

## Priority: capture speed

A common entry (a walk, a meal, an expense) must take **under 15 seconds on a phone**. Do not add steps to the capture flow for any reason that is not the entry itself.

For every change to the capture flow:

- The most common type (walk) needs the fewest taps. Count the taps for a walk before and after the change and report both numbers.
- Add no new required field to the walk entry.
- Keep the save action visible without scrolling at 375px.
- Default the time to now.
- Meal photos: preview each photo, let the user remove it before saving, compress large photos in the browser before upload, and enforce the photo limit in the UI and on the server.
- After a successful save, redirect to the timeline and confirm with visible text.

## Stack

- Vue 3 single-file components with `<script setup>`. Composition API only.
- Inertia for every page. No internal JSON API for the UI.
- CoreUI Free through its CSS only (`@coreui/coreui`). Use its classes and `--cui-*` variables.
- Do not add `@coreui/vue`, Tailwind or any other CSS framework or component library.
- Do not use CoreUI's JavaScript plugins (`data-coreui-*` attributes, `coreui.Dropdown`, `coreui.Modal`, and so on). Build the behavior with Vue state and the same CSS classes.
- Icons only through `resources/js/Components/Icon.vue`, which uses `@coreui/icons`. Do not import `@coreui/icons` anywhere else.
- Do not add a dependency without asking.

## URLs and forms

- Forms and links use literal paths, such as `form.post('/events')` or `` form.delete(`/events/${id}`) ``. The project has no Ziggy or Wayfinder; do not add one without asking.
- Use Inertia's `useForm` for every form, with `form.processing` disabling the submit button and errors shown next to the field.

## Dates and timezones

- The backend stores timestamps in UTC and shares `config('app.user_timezone')` (`America/La_Paz`) with the frontend as `page.props.app.userTimezone`.
- The frontend formats every date with that timezone through `resources/js/dateTime.js`. Never use the browser's timezone, and do not compute the user's day in the browser.

## Language

- All UI text is in English, including labels, placeholders, errors and empty states.
- Code, comments and this documentation may be in Spanish or English; keep names in English.

## Layouts and pages

- `AppLayout` wraps the signed-in application: sidebar, header, body, footer.
- `GuestLayout` wraps the signed-out pages: a centered card with the brand above it.
- Pages declare their layout with `defineOptions({ layout: ... })`.

## Authentication

- Login is **Google only**. Sign-in goes through `/auth/google/redirect`.
- Other controls on the login page (email, password, remember me, other providers) may appear for layout purposes only. They sit inside a `<fieldset disabled>` with a comment saying why, and they never submit.
- Do not add a flow that stores or checks a password.

## Component folders

- Domain components live in `resources/js/Components/<Domain>/`, for example `Events/`, `Dashboard/`, `Auth/`.
- Layout pieces (sidebar, header, footer, breadcrumb, menus) live in `resources/js/Components/Layout/`.
- Shared UI used by more than one domain lives in `resources/js/Components/Ui/`, and only after a second domain uses it.

## Styling values

- Mobile first. Design for **375px**, then extend to tablet and desktop with CoreUI's breakpoints (`lg` is 992px).
- Tap targets are at least **44px**. Use the token `--ll-tap-size: 2.75rem` and the shared class `app-tap-target`, both in `resources/css/app.css`.
- Project tokens use the prefix **`--ll-`** and live on `:root` in `resources/css/app.css`.
- Each event type has its own foreground and background tokens (`--ll-event-<type>-color` and `--ll-event-<type>-bg`), with the light values on `:root` and the dark values under `[data-coreui-theme='dark']`. Each pair meets WCAG contrast, and the type is always shown with its icon and label, never by color alone.
- Dark mode works everywhere. The theme is set on `<html>` with `data-coreui-theme`; the preference is stored in `localStorage` under `life-log-theme`.
- Keep shared tokens and shell rules in `resources/css/app.css`. A component uses a scoped `<style>` block for rules only it uses.
- The current visual reference is the CoreUI Free template in `Docs/coreui-free-bootstrap/`: dark sidebar, white header with a border, primary `#5046e5`. This is temporary and will change in a later phase, so do not restyle beyond what a task asks for.
- `Docs/coreui-free-bootstrap/` is a local reference only and is excluded from git. Copy classes and markup from it, never its heavy assets.

## Verification

Before finishing a frontend task, run and report:

```bash
npm run format:check    # npm run format to fix
npm run lint:css
npm run build
```

When the change affects a page's behavior, also run the closest PHP test with `php artisan test --compact --filter=ClassName`. If `php` is not on the PATH of your shell, say so; do not claim the tests passed.

Check the change at 375px and at desktop width, in light and dark mode, with the keyboard. If you cannot check it visually, say so in the summary.
