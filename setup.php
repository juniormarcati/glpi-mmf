<?php
/**
 * ------------------------------------------------------------------------
 * GLPI Mobile Menu Fix (glpi-mmf)
 * ------------------------------------------------------------------------
 * Stopgap workaround for glpi-project/glpi#23124 ("Cannot expand menu on
 * mobile phone") until the upstream core fix ships. Purely additive: it
 * only injects a small JS file via GLPI's supported add_javascript plugin
 * hook and never touches a core file.
 *
 * https://github.com/juniormarcati/glpi-mmf
 * ------------------------------------------------------------------------
 */

if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access this file directly");
}

define('PLUGIN_MMF_VERSION', '1.0.0');
define('PLUGIN_MMF_MIN_GLPI', '11.0.0');
define('PLUGIN_MMF_MAX_GLPI', '11.0.99');

function plugin_init_mmf()
{
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['mmf'] = true;
    $PLUGIN_HOOKS[\Glpi\Plugin\Hooks::ADD_JAVASCRIPT]['mmf'] = 'js/fix.js';
}

function plugin_version_mmf(): array
{
    return [
        'name'         => 'Mobile Menu Fix',
        'version'      => PLUGIN_MMF_VERSION,
        'author'       => '<a href="https://www.marcati.com.br">Marcati</a>',
        'license'      => 'GPLv3+',
        'homepage'     => 'https://github.com/juniormarcati/glpi-mmf',
        'requirements' => [
            'glpi' => [
                'min' => PLUGIN_MMF_MIN_GLPI,
                'max' => PLUGIN_MMF_MAX_GLPI,
            ],
            'php' => ['min' => '8.1'],
        ],
    ];
}

function plugin_mmf_check_prerequisites(): bool
{
    return true;
}

function plugin_mmf_check_config(): bool
{
    return true;
}

function plugin_mmf_install(): bool
{
    // No DB schema/config needed — this plugin only injects a static JS file.
    return true;
}

function plugin_mmf_uninstall(): bool
{
    return true;
}
