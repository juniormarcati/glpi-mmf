/**
 * Workaround for glpi-project/glpi#23124 ("Cannot expand menu on mobile phone").
 *
 * templates/layout/parts/menu.html.twig blocks Bootstrap's dropdown-open event
 * whenever <body> has the "navbar-collapsed" class (the "fold_menu" user
 * preference), assuming the CSS-only hover flyout will take over instead.
 * That hover CSS only exists at >=992px (see _global-menu.scss, media-breakpoint-up(lg)),
 * so on phones the class blocks the menu with no fallback and it can never open.
 *
 * This keeps the desktop fold preference untouched in the DB and only strips
 * the class client-side while the viewport is below the breakpoint the
 * feature was actually designed for.
 */
(function () {
    var DESKTOP_QUERY = '(min-width: 992px)';

    function syncMobileMenuState() {
        if (!window.matchMedia(DESKTOP_QUERY).matches) {
            document.body.classList.remove('navbar-collapsed');
        }
    }

    document.addEventListener('DOMContentLoaded', syncMobileMenuState);
    window.addEventListener('resize', syncMobileMenuState);
})();
