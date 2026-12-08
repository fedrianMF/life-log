# Keyboard and focus

## Make everything work with the keyboard

Every interactive element is reachable with Tab, in an order that follows the visual order, and operable with Enter or Space. Do not use a positive `tabindex`; fix the DOM order instead.

## Keep focus visible

Never remove the focus outline without a visible replacement. Style focus with `:focus-visible`, so keyboard users see it and mouse clicks do not leave a ring behind.

Bad:

```css
button:focus {
    outline: none;
}
```

Good:

```css
.menu-button:focus-visible {
    outline: 2px solid var(--app-focus-ring-color);
    outline-offset: 2px;
}
```

## Close menus and panels with Escape and return focus

When a menu, dropdown, or panel opens, Escape closes it and focus returns to the control that opened it. Otherwise keyboard users are left at the top of the page.

```js
function closeMenu() {
    isOpen.value = false;
    toggleButton.value?.focus();
}
```

Close the menu on an outside click too, and remove the document listeners when it closes or unmounts.

## Trap focus only inside modal dialogs

A modal dialog moves focus inside when it opens, keeps Tab and Shift+Tab inside while open, closes with Escape, and returns focus to the opener. Prefer the native `<dialog>` element with `showModal()`, which handles most of this. A non-modal menu does not trap focus.

```html
<dialog id="confirm-dialog" aria-labelledby="confirm-title">
    <h2 id="confirm-title">Delete this item?</h2>
    ...
</dialog>
```

## Move focus after a change that the user did not trigger in place

When an action replaces the content the user was on (a step in a wizard, an item removed from a list), move focus to a sensible place: the new heading, the next item, or the list. Do not leave focus on an element that no longer exists.
