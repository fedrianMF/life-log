# Persistent layouts

## Declare the layout in the page (A)

Pages declare their layout with `defineOptions({ layout: SomeLayout })`. Inertia renders the page inside the layout's default slot and keeps the layout mounted between visits, so sidebar state, scroll positions, and audio players survive navigation.

```vue
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';

defineOptions({ layout: AppLayout });
</script>
```

Bad: wrapping the page template in `<AppLayout>` on some pages and using `defineOptions` on others. Pick the project's convention and use it everywhere.

## Keep page state out of a persistent layout (A)

A persistent layout outlives the page. State that belongs to one page, stored in the layout, leaks into the next page. Keep it in the page, or in shared props from the server.

## Do not branch on the page name inside a layout (A)

A layout that checks `usePage().component` to change its content is coupled to every page. Put page-specific content in the page.

## Know the named-slot limit (B)

A persistent layout set through `defineOptions` receives the page in its default slot only; the page cannot fill the layout's named slots that way. When a page needs a named slot (page actions in the header, for example), either render that content inside the page's own area, or wrap the layout explicitly in the page template for that page and accept that the layout is not persistent there.

## Nest layouts with an array (C)

When a section of the app needs a second frame (settings with a sub-navigation), pass an array: `defineOptions({ layout: [AppLayout, SettingsLayout] })`. Keep each layout a frame with a slot.
