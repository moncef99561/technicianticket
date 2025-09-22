<?php
namespace GlpiPlugin\Technicianticket;

class Menu {
    public static function getMenuContent() {
        return [
            'title' => 'Fiches préventives',
            'page'  => '/plugins/technicianticket/front/fiches_list.php',
            'icon'  => 'fas fa-tools'
        ];
    }
}
