<?php

function plugin_technicianticket_ticketForm($params) {
    if (!($params['item'] instanceof Ticket)) return;
    if (!Session::haveRight("config", READ) && !Session::haveRight("ticket", CREATE)) return;

    $ticket = $params['item'];
    $estPreventif = (int)($ticket->fields['estPreventif'] ?? 0);
    $selectedPlanning = (int)($ticket->fields['planning_id'] ?? 0);

    // Champ Préventif
    echo "<tr class='tab_bg_1'>";
    echo "<td width='20%' style='vertical-align:middle; padding-left:5px;'>Préventif ?</td>";
    echo "<td style='padding:5px 0 5px 15px;'>"; 
    echo "<select name='estPreventif' id='dropdown_estPreventif' class='form-select' style='width:265px; margin: 10px 0;' onchange='togglePlanningSelect()'>";
    echo "<option value='' ".($estPreventif !== 0 && $estPreventif !== 1 ? "selected" : "").">------</option>";
    echo "<option value='1' ".($estPreventif === 1 ? "selected" : "").">Oui</option>";
    echo "<option value='0' ".($estPreventif === 0 ? "selected" : "").">Non</option>";
    echo "</select>";
    echo "</td>";
    echo "</tr>";

    // Liste des plannings préventifs
    $display = ($estPreventif === 1) ? "table-row" : "none";
    echo "<tr class='tab_bg_1' id='row_planning_select' style='display:$display;'>";
    echo "<td style='vertical-align:middle; padding-left:5px;'>Planning préventif</td>";
    echo "<td style='padding:5px 0 5px 15px;'>";
    echo "<select name='planning_id' class='form-select' style='width:265px; margin-top:10px'>";
    echo "<option value=''>------</option>";

    global $DB;
    try {
        $result = $DB->request("SELECT id, name, date FROM glpi_planningexternalevents WHERE estPreventif = 1");
        foreach ($result as $row) {
            $selected = ($selectedPlanning == $row['id']) ? "selected" : "";
            echo "<option value='".$row['id']."' $selected>".$row['name']." (".$row['date'].")</option>";
        }
    } catch (Exception $e) {
        echo "<option disabled>Erreur lors du chargement des plannings</option>";
    }

    echo "</select>";
    echo "</td></tr>";

    echo "<script>
        function togglePlanningSelect() {
            var select = document.getElementById('dropdown_estPreventif');
            var row = document.getElementById('row_planning_select');
            row.style.display = (select.value == '1') ? 'table-row' : 'none';
        }
    </script>";
}

function plugin_technicianticket_planningForm($params) {
    if (!($params['item'] instanceof PlanningExternalEvent)) return;
    if (!Session::haveRight("config", READ)) return;

    $planning = $params['item'];
    $estPreventif = (int)($planning->fields['estPreventif'] ?? 0);

    echo "<tr class='tab_bg_1'>";
    echo "<td width='20%' style='vertical-align:middle; padding-left:5px; padding-right:10px;'>Préventif ?</td>";
    echo "<td style='padding:5px 0 5px 15px;'>";
    echo "<select name='estPreventif' class='form-select' style='width:80px; margin-left:150px'>";
    echo "<option value=''>------</option>";
    echo "<option value='1' ".($estPreventif == 1 ? "selected" : "").">Oui</option>";
    echo "<option value='0' ".($estPreventif == 0 ? "selected" : "").">Non</option>";
    echo "</select>";
    echo "</td></tr>";
}

// Sauvegarde (Ticket ou Planning)
function plugin_technicianticket_post_item_save($item) {
    global $DB;

    try {
        if ($item instanceof Ticket) {
            $update = [];
            $update['estPreventif'] = isset($_POST['estPreventif']) ? (int)$_POST['estPreventif'] : 0;
            $update['planning_id'] = isset($_POST['planning_id']) && $_POST['planning_id'] > 0 ? (int)$_POST['planning_id'] : null;
            if (!empty($update)) $DB->update('glpi_tickets', $update, ['id' => $item->getID()]);
        } elseif ($item instanceof PlanningExternalEvent) {
            $update = ['estPreventif' => isset($_POST['estPreventif']) ? (int)$_POST['estPreventif'] : 0];
            $DB->update('glpi_planningexternalevents', $update, ['id' => $item->getID()]);
        }
    } catch (Exception $e) {
    echo "<div class='ui-state-error ui-corner-all' style='padding:5px; margin-bottom:10px;'>
            Erreur lors de la sauvegarde : ".htmlspecialchars($e->getMessage())."
          </div>";
    }
}

// Recherche avancée
function plugin_technicianticket_getAddSearchOptions($itemtype) {
    $s = [];
    if ($itemtype == 'Ticket') {
        $s[10001] = [
            'table'    => 'glpi_tickets',
            'field'    => 'estPreventif',
            'name'     => __('Préventif', 'technicianticket'),
            'datatype' => 'bool'
        ];
    } elseif ($itemtype == 'PlanningExternalEvent') {
        $s[10002] = [
            'table'    => 'glpi_planningexternalevents',
            'field'    => 'estPreventif',
            'name'     => __('Préventif', 'technicianticket'),
            'datatype' => 'bool'
        ];
    }
    return $s;
}
