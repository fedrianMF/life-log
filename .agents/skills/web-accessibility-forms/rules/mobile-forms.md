# Forms used often on a phone

Apply these rules to any form that a user fills many times, especially on a phone. If the project sets a time or tap target for a form, its rules file states it.

## Ask only for what the common case needs

Every field is a tap and a decision. Show the fields the most common case needs, and put the rest behind a control the user opens on demand ("More details"). Question every new required field: it slows down every future use of the form.

## Default what you can

A default for the current date and time is better than a required picker. Remember the last choice when it is likely to repeat. Preselect the most common option.

## Use the right input type and keyboard

The phone shows a different keyboard for each input type. The right one saves taps and errors.

| Data | Attributes |
| --- | --- |
| Amount or measurement | `type="number"` (or `type="text"`) with `inputmode="decimal"` |
| Whole number | `inputmode="numeric"` |
| Date and time | `type="datetime-local"`, `type="date"`, or `type="time"` |
| Email, phone, URL | `type="email"`, `type="tel"`, `type="url"` |
| Photo | `type="file"` with `accept="image/*"` |

Set `autocomplete` on known fields (name, email, address) and `enterkeyhint` (`next`, `done`) so the keyboard moves the user forward. Use `autocapitalize="sentences"` on free text such as notes, and `autocapitalize="off"` on codes.

```html
<label for="amount">Amount</label>
<input id="amount" type="number" inputmode="decimal" step="0.01" enterkeyhint="next" />
```

## Keep the primary action in reach

The save button is visible without scrolling at the narrowest phone width the project targets. Use a sticky action bar only when the form is long enough to need it, and keep it clear of the safe area.

## Never lose what the user typed

Disable the submit button while the request is in flight, so a slow connection cannot save twice. When the save fails, keep every value and show the error next to its field. Do not clear the form until the save succeeds.

## Confirm the save and move on

After a successful save, take the user where they expect to go next, usually the list that now contains the new item, and confirm the save with visible text, not only an animation.

## Handle photos and files with care

- Show a preview of each selected image, and let the user remove it before saving.
- Compress large images in the browser before upload when the server does not need the original size. It saves the user's data and time.
- Enforce file limits (count, size, type) in the UI and on the server. The UI check is a convenience; the server check is the rule.
- Show upload progress when an upload can take long enough to notice.

## Review checklist

- Count the taps for the most common case before and after the change, and report both numbers.
- Check that no new required field was added to the most common case.
- Check that the save action is reachable without scrolling at the narrowest phone width.
- Check that a failed save keeps every value.
