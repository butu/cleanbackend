# Design

The design rules of Clean Backend: what decisions are based on, which values apply and how new styling is added.
What the theme visibly changes is described in the [README](README.md).

## Principles

The backend is a working tool for editors. Every rule should make one question faster to answer: where am I, what
can I do here, what matters. Whatever does not help with that recedes.

1. Fills, not lines. Areas are separated by background tone and shadow. A border line exists only where it has a
   job: text fields, checkboxes, switches, the split between safe and destructive menu items, groups with their own
   title.
2. Three levels of depth. Tinted ground, white surface, floating layer. Page, column and element in the page module
   are these three levels; the dashboard and the login follow the same model.
3. One primary action per area. Only the primary button has a coloured fill ("Save", "Log in"). Everything else is
   a neutral fill or a ghost button without a fill.
4. Same sizes for the same things. Fields and buttons share heights, radii and font size, so a row of field and
   button lines up.
5. Quiet at rest. Row actions, insert points and tools are faded at rest and reach full strength on hover or
   keyboard focus. Faded, they still keep 3:1 contrast.
6. No duplicates. Information shown elsewhere already (page type under the title, record type, language flag in a
   language column) is dropped.
7. Motion only on appearance. What newly appears is animated, so its origin is clear. Nothing moves permanently.

## Colours

All colours are CSS variables in the token block at the top of `base.css`. Light and dark values share one line
via `light-dark()`.

### Brand colours

| Token | Default | Used for |
| --- | --- | --- |
| `--clean-primary` | `#202226` | Frame of top bar and module menu |
| `--clean-secondary` | `#1f5dc1` | Primary buttons, links, focus, selection, insertion line |

Both can be set in the extension configuration. Every shade below is derived from them with `color-mix()` and
must not be entered as a fixed value.

| Token | Derived from | Used for |
| --- | --- | --- |
| `--clean-chrome`, `-hover`, `-active` | Primary, 6 % and 11 % white | Frame and its states |
| `--clean-chrome-dark`, `-dark-hover` | Primary, 30 % and 10 % black | Frame in dark mode |
| `--clean-accent` | Secondary | Base of core's primary states |
| `--clean-accent-tint` | Secondary on white or dark grey | Selection fills |
| `--clean-accent-text` | Secondary, darkened or lightened | Links and accent text |

The text on the frame (`--clean-chrome-text`, `#c9ccd1`) is fixed, so the primary colour has to be dark.

### Neutral tones

| Token | Light | Dark | Used for |
| --- | --- | --- | --- |
| `--clean-canvas` | `#f6f7fa` | `#1b1d21` | Tinted ground, lowest level |
| `--clean-surface` | `#ffffff` | `#24272c` | Sheet, cards, dialogs |
| `--clean-fill` | `#eef0f4` | `#2f3339` | Neutral buttons, nested records |
| `--clean-fill-hover` | `#e2e5ec` | `#3a3f46` | Hover on fills |
| `--clean-border` | `#e6e9f0` | `#33373e` | Hairlines in tables and menus |
| `--clean-input-border` | `#c4c9d2` | `#40454d` | Text field borders |
| `--clean-field-border` | `#838996` | `#7c838f` | Borders of checkboxes, switches, empty slots (3:1) |
| `--clean-muted` | `#575e72` | `#9aa2ba` | Secondary text, table header labels |

The frame is always dark. Top bar and module menu force `color-scheme: only dark`, so `light-dark()` always returns
the dark value there. Colour changes of the frame between light and dark mode use `[data-color-scheme=dark]` and
`prefers-color-scheme`, not `light-dark()`.

## Sizes

| Element | Value |
| --- | --- |
| Font | Inter if installed on the machine, otherwise the system font; 13 px body text, 12 px secondary text |
| Fields and buttons | 40 px high, small 32 px |
| Radius | 8 px for cards and dialogs (`--clean-radius`), 6 px for fields and buttons (`--clean-radius-sm`) |
| Switches | 40 × 22 px |
| Form column | at most 60 rem |
| Edit drawer | width of the form column |
| Logo in the top bar | at most 26 px high |
| Table cells | 10 px × 16 px padding |
| Module title to content | 24 px |
| Tabs to content | 20 px |
| Page module row | 80 × 56 px thumbnail |

## Depth and shadows

| Token | Used for |
| --- | --- |
| `--clean-shadow-card` | Cards at rest: content elements, widgets |
| `--clean-shadow-card-hover` | Cards on hover |
| `--clean-shadow-overlay` | Floating layers: dialogs, menus, login card |

A shadow barely shows in dark mode, so `--clean-shadow-overlay` includes a faint light ring that carries the edge.

## States

| State | Appearance |
| --- | --- |
| Hover | Fill (`--clean-fill` or `--clean-fill-hover`), no extra border line |
| Keyboard focus | 2 px ring in `--clean-focus`, at least 3:1 on light and dark surfaces |
| Selected | Fill in `--clean-accent-tint` |
| Active tab | White surface in the segmented control |
| Hidden | Hatched edge, card without white surface and shadow |
| Disabled | Hidden rather than an empty box when the action is never available to editors |

Hover alone never carries information that keyboard users would miss. Whatever appears on hover also appears on
`:focus-within`. On touch devices without hover these elements are always visible.

## Motion

| Element | Animation |
| --- | --- |
| Dropdown | 0.12 s fade in, 4 px from above |
| Notification | 0.2 s fade in, 24 px from the right |
| Tab switch | 0.15 s fade in |
| Hover transitions | 0.15 s opacity or shadow |

Only `opacity` and `translate` are animated. With `prefers-reduced-motion: reduce` the theme's own animations are
off and all transitions take 0 s. Core loading spinners keep turning. Core animates modals, collapsible sections
and dismissing notifications itself; the theme adds nothing there.

## Accessibility

- Even secondary text (`--clean-muted`) reaches at least 4.5:1 on every surface, checkbox and switch borders at
  least 3:1, in light and dark mode.
- Visually hidden labels stay in the DOM as accessible name; only the icon is drawn.
- Small targets grow: switches and checkboxes in lists are larger than in core.
- In Windows high contrast mode (`forced-colors: active`), borderless surfaces get a system colour edge; the active
  module, keyboard focus and the insertion line use `Highlight`.

## Adding styling

### Files

The stylesheets in `Resources/Public/Css/` are all loaded, in alphabetical order. At equal specificity the later
file wins.

| File | Content |
| --- | --- |
| `base.css` | Tokens, frame, navigation, buttons, tabs, tables, page module cards, motion, high contrast mode |
| `dialogs.css` | Modals, new content wizard, context menu, dropdowns, edit drawer |
| `files.css` | File list |
| `forms.css` | Edit form, nested records, switches, character counter |
| `list.css` | Record list, page tree |
| `login.css` | Login page |
| `page.css` | Row layout of content elements in the page module |

New colours, radii or shadows go into the token block at the top of `base.css` as tokens. All other rules use
tokens only, no fixed values.

### Scope

Every rule starts with `[data-theme^=clean]` so it applies to both variants and leaves users on a core theme
untouched. Rules for editors only start with `[data-theme=clean-focus]`. The login page has no `data-theme`
attribute; its rules in `login.css` start with `.typo3-login`.

Where core sets values through its own variables (`--typo3-btn-bg`, `--typo3-panel-bg` …), the variable is
overridden rather than the property. Components in a shadow DOM, such as the new content wizard, can only be
reached this way.

### Comments

Every non-obvious rule gets a short English comment that states the why: which core problem it solves or which
design rule it implements. What the rule does is in the code.

### Content elements in the page module

The row layout depends on the classes `clean-preview__row`, `__thumb`, `__thumb--icon`, `__body`, `__title`,
`__excerpt` and `__meta` in the backend preview. The markup is in the [README](README.md#custom-content-elements).
