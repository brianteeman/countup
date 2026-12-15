# Count Up

A Joomla site module that displays an animated number with an optional label, description and link.

The digit animation uses CSS registered custom properties. The module contains no JavaScript.

## Parameters

- Target number
- Optional prefix and suffix
- Thousands separator
- Optional label and description
- Optional link
- Number font size (em)

## Compatibility

The animated effect requires browser support for registered CSS custom properties and the CSS functions used by the digit display. Browsers without the required support display the final number immediately. Visitors who request reduced motion also see the final number without animation.

## Installation

Package the contents of this repository's module source as `mod_countup.zip`, then install it through Joomla's extension installer.

## Development

Development takes place on the `development` branch. Do not commit or merge changes to `main` without the repository owner's explicit permission.
