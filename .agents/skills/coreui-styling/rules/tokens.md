# Design tokens and colors

Source: CSS custom properties best practice and CoreUI Free v5 theming.

## Use tokens, not literal values

- Every color, radius, border width, and shadow comes from a token: a CoreUI `--cui-*` variable or a project token defined once in a `:root` block.
- Do not write a literal color (`#fff`, `rgb()`, `hsl()`) in a component or rule. A literal color does not follow the theme.
- Use the semantic CoreUI token for the role: `--cui-body-color` for text, `--cui-body-bg` for surfaces, `--cui-secondary-color` for secondary text, `--cui-border-color` for borders, `--cui-primary` for accents, `--cui-danger` for destructive states, `--cui-focus-ring-color` for focus.
- Use `color-mix(in srgb, <token> <percent>%, transparent)` for tints. Do not write a new `rgba()` value.

## Project tokens

- Define a project token only when the same value is used in more than one place, or when it carries a domain meaning.
- Define project tokens on `:root` with a project prefix. Use the prefix `--ll-` for Life Log tokens.
- Name tokens by role, not by value: `--ll-event-walk-bg`, not `--ll-light-blue`.

## Domain colors

- Event categories need their own colors so each category is recognizable at a glance.
- Define each category's foreground and background as tokens, then give each one a dark-mode value in the same change (see `rules/dark-mode.md`).
- Check that each foreground and background pair meets WCAG 2.2 contrast: 4.5:1 for text under 24px, 3:1 for large text and UI components (SC 1.4.3 and 1.4.11).
- Never convey a category only by color. Pair it with an icon and a text label (SC 1.4.1).

## Checks

- Search the diff for `#`, `rgb(`, and `hsl(`. Each new hit must be a token definition.
- Check the contrast of every new text and background pair in both themes.
