# Changelog

All notable changes to this extension. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
versions follow [Semantic Versioning](https://semver.org/).

## [Unreleased]

First iteration, no version number yet.

### Added

- The themes "Clean" and "Clean (focus)" are available in the user settings. Users without a choice of their own
  get "Clean".
- "Clean (focus)" hides the version number, the cache, reload and share buttons, record IDs and the info and arrow
  buttons of nested records for editors. Record list tools appear only on pointer or keyboard focus.
- The editor preset `Configuration/TsConfig/User/Editor.tsconfig` fixes the focus theme, starts in the page module,
  hides technical fields and shortens the context menu.
- Primary and secondary colour can be set in the extension configuration. All shades are derived from them.
  Invalid values are ignored.
- The page module shows content elements as uniform rows when their backend preview uses the `clean-preview__*`
  classes. Other previews are cut to two lines.
- Dropdowns, notifications and tab switches fade in briefly. With reduced motion they stay off.
- The login page takes over the theme's card, fields, primary button and colours.
- In Windows high contrast mode, system colours replace fills and shadows.

### Changed

- The top bar and the module menu form a dark frame; the work area sits on it as a sheet with a rounded corner.
  Module icons are monochrome, the project logo is at most 26 px high.
- Fills and shadows separate areas instead of border lines. Messages, panels, widgets, dialogs and menus no longer
  have a visible border.
- Fields and buttons are 40 px high, small variants 32 px. Body text is 13 px, secondary text 12 px. Switches are
  40 × 22 px.
- Text fields have a light border, checkboxes and switches a stronger one with 3:1 contrast.
- Tabs are a segmented control. Every tab starts 20 px below the tab bar.
- Forms are one column of at most 60 rem with text fields of equal width. The edit drawer is as wide as the form
  and has no full-screen button anymore.
- Nested records are grey areas without a border. Allowed file extensions are subtle chips. The character counter
  is grey text on the label line.
- In the page module every column is a tinted tray with white cards. The insert button sits as a dot between the
  cards; the insertion line appears only when it is targeted. Hidden elements are hatched.
- Dashboard widgets are white cards on a tinted background.
- Tables have no zebra stripes. Row actions are faded icons that reach full strength on hover or focus.
- Context menu entries no longer wrap.
- Light mode contrast was raised, mainly for muted text and field borders.
