# Capture speed

Use these practices for any form that a user fills many times a day on a phone. If the project sets a time target for an entry, the project's docs state it.

## Fewest fields

- Ask only for what a common entry needs. Put every other field behind a control the user opens on demand.
- Each extra required field adds a tap and a decision. Question every new required field.
- Use defaults for the common case. A default for the current time is better than a required time picker.

## Input types

- Use the HTML input type that matches the data: `type="number"` with `inputmode="decimal"` for amounts, `type="datetime-local"` for timestamps, `type="file"` with `accept="image/*"` for photos.
- Set `autocomplete` to the correct value for known fields, and `enterkeyhint` (`next`, `done`) so the phone's keyboard moves the user forward.
- Use `autocapitalize="sentences"` only on free text such as notes, and `autocapitalize="off"` on codes and numbers.

## Submission

- Keep the primary action visible without scrolling at 375px width. Use a sticky footer only when it is needed.
- Disable the submit button while `form.processing` is true, so a slow connection does not cause double saves.
- Keep the user's input when a save fails. Show the error next to the field.

## Feedback

- After a successful save, navigate to the list with an Inertia redirect. Do not leave the user on an empty form.
- Confirm a save with visible text, not only an animation.

## Photos

- Compress photos in the browser before upload when the file is larger than the upload needs.
- Show each photo as a preview and let the user remove it before saving.
- Respect the photo limit in the UI and on the server. The UI check is only a convenience.

## Review checklist for capture changes

- Count the taps for the most common entry before and after the change, and report both numbers.
- Check that the save action is reachable without scrolling at 375px width.
- Check that no new required field was added to the common entry.
