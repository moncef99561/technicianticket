<?php
require_once __DIR__ . '/inc/Menu.php';
require_once __DIR__ . '/hook.php';

use Glpi\Plugin\Hooks;
use GlpiPlugin\Technicianticket\Menu;

function plugin_init_technicianticket() {
    global $PLUGIN_HOOKS;

    // CSRF compliant
    $PLUGIN_HOOKS['csrf_compliant']['technicianticket'] = true;

    // Ajouter CSS et JS
    $PLUGIN_HOOKS['add_javascript']['technicianticket'] = [
        'front/js/technicianticket.js'
    ];
    $PLUGIN_HOOKS['add_css']['technicianticket'] = [
        'front/css/technicianticket.css'
    ];

    // Formulaire pour Ticket et PlanningExternalEvent
    $PLUGIN_HOOKS['post_item_form']['technicianticket'] = function($params) {
        try {
            if ($params['item'] instanceof Ticket) {
                plugin_technicianticket_ticketForm($params);
            } elseif ($params['item'] instanceof PlanningExternalEvent) {
                plugin_technicianticket_planningForm($params);
            }
        } catch (Exception $e) {
            echo "<div class='ui-state-error ui-corner-all' style='padding:5px; margin-bottom:10px;'>
                    Erreur lors de l'affichage du formulaire : ".htmlspecialchars($e->getMessage())."
                  </div>";
        }
    };

    // Sauvegarde après ajout ou modification
    $PLUGIN_HOOKS['post_item_add']['technicianticket'] = function($item) {
        try {
            plugin_technicianticket_post_item_save($item);
        } catch (Exception $e) {
            echo "<div class='ui-state-error ui-corner-all' style='padding:5px; margin-bottom:10px;'>
                    Erreur lors de la sauvegarde : ".htmlspecialchars($e->getMessage())."
                  </div>";
        }
    };

    $PLUGIN_HOOKS['post_item_update']['technicianticket'] = function($item) {
        try {
            plugin_technicianticket_post_item_save($item);
        } catch (Exception $e) {
            echo "<div class='ui-state-error ui-corner-all' style='padding:5px; margin-bottom:10px;'>
                    Erreur lors de la mise à jour : ".htmlspecialchars($e->getMessage())."
                  </div>";
        }
    };

    // Recherche avancée
    $PLUGIN_HOOKS['plugin_get_add_search_options']['technicianticket'] = 'plugin_technicianticket_getAddSearchOptions';

    // Menu du plugin
    $PLUGIN_HOOKS[Hooks::MENU_TOADD]['technicianticket'] = [
        'plugins' => Menu::class
    ];
}

function plugin_version_technicianticket() {
    return [
        'name'           => "Fiche préventive",
        'version'        => '1.0.0',
        'author'         => 'Mounssif',
        'license'        => 'GPLv2+',
        'homepage'       => 'https://glpi-project.org',
        'minGlpiVersion' => '10.0'
    ];
}

function plugin_technicianticket_check_prerequisites() {
    return version_compare(GLPI_VERSION, '10.0', '>=');
}

function plugin_technicianticket_check_config() {
    return true;
}

// Installation : ajoute les colonnes si elles n'existent pas
function plugin_technicianticket_install() {
    global $DB;
    try {
        $tables = [
            'glpi_tickets' => ['estPreventif' => "TINYINT(1) NOT NULL DEFAULT 0", 
                               'planning_id'  => "INT(11) UNSIGNED NULL DEFAULT NULL"],
            'glpi_planningexternalevents' => ['estPreventif' => "TINYINT(1) NOT NULL DEFAULT 0"]
        ];

        foreach ($tables as $table => $fields) {
            foreach ($fields as $field => $definition) {
                if (!$DB->fieldExists($table, $field)) {
                    $DB->queryOrDie(
                        "ALTER TABLE `$table` ADD `$field` $definition",
                        "Erreur lors de l'ajout du champ $field dans $table"
                    );
                }
            }
        }
    } catch (Exception $e) {
        echo "<div class='ui-state-error ui-corner-all' style='padding:5px; margin-bottom:10px;'>
                Erreur lors de l'installation : ".htmlspecialchars($e->getMessage())."
              </div>";
        return false;
    }

    return true;
}

// Désinstallation : supprime les colonnes
function plugin_technicianticket_uninstall() {
    global $DB;
    try {
        $tables = [
            'glpi_tickets' => ['estPreventif', 'planning_id'],
            'glpi_planningexternalevents' => ['estPreventif']
        ];

        foreach ($tables as $table => $fields) {
            foreach ($fields as $field) {
                if ($DB->fieldExists($table, $field)) {
                    $DB->queryOrDie(
                        "ALTER TABLE `$table` DROP `$field`",
                        "Erreur lors de la suppression du champ $field dans $table"
                    );
                }
            }
        }
    } catch (Exception $e) {
        echo "<div class='ui-state-error ui-corner-all' style='padding:5px; margin-bottom:10px;'>
                Erreur lors de la désinstallation : ".htmlspecialchars($e->getMessage())."
              </div>";
        return false;
    }

    return true;
}
