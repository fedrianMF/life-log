# Destructive actions

## Never delete on the first click

A mis-tap on a phone or a stray Enter must not destroy data. Add a confirmation step: an inline "Are you sure?" with a second button, or a confirmation dialog.

## Name what will be deleted

The confirmation says what will be lost, and the confirm button states the action. "OK" and "Yes" force the user to re-read the question.

Bad:

```html
<p>Are you sure?</p>
<button type="button">OK</button>
```

Good:

```html
<p>Delete the invoice from March 3? This cannot be undone.</p>
<button type="button" class="btn btn-danger">Delete invoice</button>
<button type="button" class="btn btn-secondary">Keep invoice</button>
```

## Put focus on the safe option

When the confirmation opens, focus the cancel button, so a repeated Enter does not confirm by accident. Escape cancels.

## Offer undo when you can

When the backend supports it, a soft delete with an "Undo" message is friendlier than a confirmation and just as safe.
