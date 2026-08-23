# GLPI Mobile Menu Fix (glpi-mmf)

A tiny, purely-additive GLPI 11 plugin that works around
[glpi-project/glpi#23124](https://github.com/glpi-project/glpi/issues/23124)
— *"Cannot expand menu on mobile phone"* — until the upstream core fix ships.

## The bug

`templates/layout/parts/menu.html.twig` blocks Bootstrap's native
`show.bs.dropdown` event whenever `<body>` has the `navbar-collapsed`
class (the `fold_menu` user preference), assuming a CSS-only `:hover`
flyout will take over instead. That CSS rule only exists at
`min-width: 992px` (`css/includes/components/_global-menu.scss`), and
touch devices have no `:hover` anyway — so below that breakpoint, any
user whose `fold_menu` preference is truthy gets their sidebar category
dropdowns permanently blocked with no fallback: the menu looks like it
cannot be expanded at all.

A core fix has been proposed upstream: see the linked PR on the issue.
This plugin exists only as a stopgap for instances that need the fix
before that lands in a release.

## What it does

One JS file, injected via GLPI's supported `add_javascript` plugin hook
(`Glpi\Plugin\Hooks::ADD_JAVASCRIPT`) — no core file is modified. On
`DOMContentLoaded`/`resize`, it removes the `navbar-collapsed` class
from `<body>` whenever the viewport is below 992px (the same breakpoint
the SCSS already uses). The desktop fold preference itself is left
untouched in the database; only the client-side class is adjusted, and
only outside the breakpoint the feature was designed for.

## Requirements

- GLPI 11.0.x
- PHP >= 8.1

## Installation

```bash
cd /var/www/glpi/plugins
git clone https://github.com/juniormarcati/glpi-mmf.git mmf
cd /var/www/glpi
php bin/console plugin:install mmf
php bin/console plugin:activate mmf
```

Or download a release archive and extract it as `plugins/mmf/`.

## Uninstalling

```bash
php bin/console plugin:deactivate mmf
php bin/console plugin:uninstall mmf
rm -rf plugins/mmf
```

## License

GPLv3+, same as GLPI itself. See [LICENSE](LICENSE).
