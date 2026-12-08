# Clean Backend

A backend theme for TYPO3 14, built for editors. It makes the backend calmer and easier to scan without removing
features or rebuilding modules. The extension is almost entirely CSS and fits into any TYPO3 14 project.

The theme changes how the backend looks and how much of it competes for attention at once. Workflows,
permissions and data structures stay as they are. A user who switches to another theme in the user settings gets
the standard backend back.

## Two variants

The user settings offer two new entries under "Theme".

"Clean" is meant for admins and integrators. The look changes, every tool stays visible.

"Clean (focus)" is the variant for editors. It looks the same and also hides what only technical maintenance
needs: the TYPO3 version number, the buttons to clear the cache, reload and share, the record ID, and the info and
arrow buttons on nested records. In the record list, the column picker, download and multi-selection recede and
only appear once the pointer or keyboard reaches them.

Users who have not picked a theme get "Clean".

## What changes

### Frame and navigation

The top bar and the module menu form one dark frame. The work area sits on it like a sheet with a rounded corner.
Module icons are monochrome instead of colourful tiles; active and hovered entries get a soft fill instead of a
border. The project logo in the top bar is at most 26 px high.

In the page tree, the selected page gets a tinted background instead of a solid bar. The page type bar above the
tree wraps instead of hiding part of it behind a toggle.

### Page module

Every content element is a row of equal height: thumbnail, type, title, a short text excerpt and the most
important settings. A column reads like a list. Elements that contain other elements stay stacked cards.

Each column is a tinted tray with the elements as white cards on top, so page, column and element read as three
levels. The insert button shows as a dot between two cards; the blue insertion line appears only when the button
itself is targeted. Empty columns show a dashed placeholder. Hidden elements have a hatched edge and lie in the
tray without a shadow.

What the row shows depends on the element's backend preview. See [Custom content elements](#custom-content-elements).

### Forms

The edit form is one readable column of at most 60 rem in which all text fields have the same width. Fields and
buttons are 40 px high, small variants 32 px. Text fields have a light border like the rich text editor;
checkboxes and switches a stronger one. Switches are larger than in core.

Tabs are a segmented control instead of underlined text. Group titles are small uppercase labels, and only groups
with a title get a divider. Nested records (images, for example) are grey areas without a border. Allowed file
extensions appear as subtle chips. The character counter sits in grey on the right of the label line unless it
shows a warning or an error. The record type no longer appears a second time under the title.

The edit drawer in the page module is as wide as the form. The switch to the full-screen view is gone from the
drawer; editing happens there.

### Lists, dialogs and messages

Tables have no zebra stripes, only fine row lines and a muted header. The action icons per row are faded and
reach full strength on hover or keyboard focus. Untranslated records get an edge marker instead of a yellow row.

Dialogs, the context menu and dropdowns are white floating surfaces with a shadow instead of a border. The new
content wizard opens in medium size. Messages have no border and use body-size text.

Dropdowns, notifications and tab switches fade in briefly. Users who enabled "reduce motion" in their operating
system don't see these animations.

### Dashboard and login

Dashboard widgets are white cards on a tinted background. The login page uses the same card, fields and blue
primary button as the backend.

### Light, dark and accessibility

The theme follows the backend's light and dark mode. The frame stays dark in both. Colours for text, control
borders and focus rings are designed for the WCAG contrast ratios (4.5:1 for text, 3:1 for controls). Keyboard
focus is a 2 px ring everywhere. In Windows high contrast mode, system colours replace fills and shadows so
selection and the insertion line stay visible.

## Installation

The extension is the Composer package `bu2media/clean-backend` with the extension key `clean_backend`. It is not on
Packagist yet, so add the GitHub repository to the project's `composer.json`:

```json
"repositories": [
    { "type": "vcs", "url": "https://github.com/butu/cleanbackend" }
]
```

Then require it:

```bash
composer require bu2media/clean-backend:dev-main
```

Then clear the cache. The theme is active right away for every user who has not chosen a theme of their own.

There is a ready-made preset for editor groups. It fixes the theme to "Clean (focus)", opens the page module as
start module, hides technical fields of pages and content elements and shortens the context menu. Add this to the
TSconfig of the backend group:

```
@import 'EXT:clean_backend/Configuration/TsConfig/User/Editor.tsconfig'
```

## Colours

Settings → Extension Configuration → clean_backend offers two colours.

The primary colour paints the top bar and the module menu (default `#202226`). The text on it stays light, so the
colour has to be dark.

The secondary colour paints buttons, links, focus and selection (default `#1f5dc1`).

All shades for hover, active states and tints are derived from these two values. Hex values and colour functions
such as `rgb()`, `hsl()` or `oklch()` are accepted; anything else is ignored. The colours apply to the whole
backend and the login page.

## Custom content elements

The uniform row in the page module comes from fixed CSS classes in the backend preview. An element without these
classes shows its regular preview, cut to two lines.

```html
<div class="clean-preview__row">
    <img class="clean-preview__thumb" src="…" alt="">
    <div class="clean-preview__body">
        <p class="clean-preview__title">Title</p>
        <p class="clean-preview__excerpt">Short text excerpt</p>
    </div>
    <ul class="clean-preview__meta">
        <li>Image left</li>
    </ul>
</div>
```

Without an image, the thumbnail element carries the classes `clean-preview__thumb clean-preview__thumb--icon` and
contains the icon of the content type. Title and excerpt are cut to one line; the entries in `clean-preview__meta`
appear next to the type, separated by dots.

## Limitations

The extension supports TYPO3 14.3 only. It overrides core styles without replacing templates. If a TYPO3 update
changes class names or variables, individual styling can fall away; the backend stays usable.

## Further documents

| Topic | Document |
| --- | --- |
| Design rules, colours, sizes | [DESIGN.md](DESIGN.md) |
| Changes per version | [CHANGELOG.md](CHANGELOG.md) |

## License

GPL-2.0-or-later
