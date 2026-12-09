# Shared data, flash messages, and dates

## Read shared props with `usePage()` (A)

Data the server shares with every page (the authenticated user, flash messages, app settings) is available through `usePage().props`. Read it there instead of passing it down through several components or fetching it again.

```js
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth.user);
```

Wrap it in `computed`, because `page.props` changes on every visit.

## Do not fetch on the client what the server already sent (A)

If the controller can include the data in the Inertia response, include it there. A second request from `onMounted` adds a loading state, a flash of empty content, and a separate authorization path to keep correct. Use partial reloads (`router.reload({ only: ['items'] })`) to refresh one prop.

## Share only what most pages need (B)

Every shared prop is sent on every response. Share small, global data (user, flash, feature flags). Send page-specific data from that page's controller.

## Show flash messages from shared props (B)

Read success and error flashes from shared props, and render them in one place, usually the layout. Show them as text, not only as a color or an icon.

## Keep dates in UTC and format them with the user's timezone (A)

The server stores and sends timestamps in UTC, and shares the user's timezone as a prop. The frontend formats every date with that timezone, for example with `Intl.DateTimeFormat` and its `timeZone` option. Do not rely on the browser's timezone, which may differ from the user's setting, and do not compute "today" or day boundaries in the browser when the server already defines them.

Bad:

```js
new Date(item.created_at).toLocaleString();
```

Good:

```js
new Intl.DateTimeFormat('en-US', {
    dateStyle: 'medium',
    timeStyle: 'short',
    timeZone: page.props.timezone,
}).format(new Date(item.created_at));
```

Keep the formatting in one shared module, so every page shows dates the same way.
