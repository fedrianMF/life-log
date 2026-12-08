# Errors and status messages

## Link each error to its field

Show the error next to the field, mark the field with `aria-invalid="true"`, and point to the message with `aria-describedby`, so screen readers read the error when the field gets focus.

```html
<label for="amount">Amount</label>
<input id="amount" type="number" inputmode="decimal" aria-invalid="true" aria-describedby="amount-error" />
<p id="amount-error" class="invalid-feedback">Enter an amount greater than zero.</p>
```

Remove `aria-invalid` and the message when the user fixes the value.

## Write errors that say how to fix the problem

"Invalid input" tells the user nothing. Say what is wrong and what to do: "Enter a date in the past", "Choose at most 5 photos".

## Summarize when there are several errors

When a submit fails with errors in several fields, show a short summary at the top of the form and move focus to it, or move focus to the first invalid field.

## Show status as text

Do not convey status only by color or an icon (WCAG SC 1.4.1). A saved, failed, or pending state has text. Announce messages that appear without a page change (a "Saved" toast, a failed upload) through a live region: `role="status"` for polite messages and `role="alert"` for urgent errors.

```html
<p role="status">Saved</p>
```
