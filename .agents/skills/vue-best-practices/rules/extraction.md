# Extracting components and composables

Every component adds a name, a props contract, and another file to open. Extract only when that cost buys something: a page that reads more clearly, or duplication that is really gone.

## Decide in this order (A)

When a block of markup could become a component, stop at the first answer that fits:

1. **Is it one element with classes?** Keep it inline. A CSS class is already the reusable part.
2. **Does it repeat?** Two uses with the same structure and the same meaning justify extraction. If the two copies differ in ways that may grow apart, wait for a third use before choosing the shared shape.
3. **Does it have a domain name?** A block named after a concept the project already uses (an invoice line, a user card) belongs in that domain's folder, even with one use, when extracting it makes the page's intent clearer.
4. **Is it generic UI shared across domains?** Put it in the shared UI folder only after a second domain uses it.
5. **Is it logic without markup?** Write a composable, not a component.

## Do not extract only because a file is long (A)

Long markup that reads top to bottom is fine. Split a component when it mixes two responsibilities, not when it passes a line count.

Bad: splitting a form into `FormTop.vue`, `FormMiddle.vue` and `FormBottom.vue`, each used once and named after its position.

Good: keeping the form in one file, or extracting `AddressFields.vue` because the same address block appears in two forms.

## Avoid wrapper components that add nothing (A)

A component whose only job is to forward `class` and attributes to one element adds a file without adding meaning. Use the element and a class.

Bad:

```vue
<!-- PrimaryButton.vue -->
<template>
    <button class="btn btn-primary" v-bind="$attrs"><slot /></button>
</template>
```

Good: `<button type="submit" class="btn btn-primary">Save</button>` where it is needed.

## Do not build form generators (A)

A component that takes a list of field definitions and renders them hides the form's structure, makes special cases awkward, and fights validation and accessibility. Write the fields explicitly in the form or in a domain component.

## Do not hide variation from the parent (B)

If part of the output varies, pass the variation as a prop or a slot. Do not tuck a `v-if` inside the child that the parent cannot see or control.

## Put components where the project expects them (A)

- Group domain components in one folder per domain, using the folder convention the project already has.
- Keep generic UI shared by several domains in one shared folder. Move a component there when a second domain needs it; move it, do not copy it.
- Keep layout pieces (header, sidebar, footer, breadcrumb, menus) in a layout folder.
- Wrap the icon library in one shared icon component. Do not create one wrapper per icon.

## Composables (B)

- Put reusable logic without markup in a `composables` folder, with a `useSomething` name.
- A composable owns state and behavior (focus handling, breakpoint state, a timer) and returns refs and functions, never markup.
- Do not wrap a few lines of setup in a composable until the same setup repeats in several components.

## Naming (B)

- Name a component after what it represents: a field, a list row, a picker.
- Avoid names that describe the look (`BlueCard`, `BigButton`) or the mechanism (`Wrapper`, `Container`, `Box`).
- Avoid the suffix `Component` and generic prefixes such as `Base`, unless the project already uses them.

## Checklist before accepting an extraction

- The page still reads top to bottom without opening the child.
- The component has a few props, each typed and required or defaulted, and every event is declared.
- No child reads a sibling's DOM or reaches into its parent.
- A reviewer can point to the second use, or to the domain name, that justified it.
