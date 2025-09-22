<?php
include('../../../inc/includes.php');

Session::checkRight("ticket", READ);
global $DB;

// Récupérer les filtres
$start_date = $_GET['start_date'] ?? '';
$end_date   = $_GET['end_date'] ?? '';
$search     = $_GET['search'] ?? '';
$start      = isset($_GET["start"]) ? intval($_GET["start"]) : 0;
$limit      = 5;

// Conditions SQL pour le filtre
$where = " WHERE t.estPreventif = 1 ";
if ($start_date) {
    $where .= " AND t.date >= '".$DB->escape($start_date)."' ";
}
if ($end_date) {
    $where .= " AND t.date <= '".$DB->escape($end_date)."' ";
}
if ($search) {
    $where .= " AND t.name LIKE '%".$DB->escape($search)."%' ";
}

// 1 Compter le total des fiches préventives
$queryCount = "SELECT COUNT(*) AS total FROM glpi_tickets t $where";
$resCount = $DB->query($queryCount);
$totalFiches = $DB->result($resCount, 0, "total");

// 2 Récupérer les tickets avec pagination et planning lié
$queryTickets = "SELECT t.id, t.name, t.date, t.status, t.planning_id, p.name AS planning_name
                 FROM glpi_tickets t
                 LEFT JOIN glpi_planningexternalevents p ON t.planning_id = p.id
                 $where
                 ORDER BY t.date DESC
                 LIMIT $start, $limit";
$resultTickets = $DB->query($queryTickets);

// 3 Nombre total de plannings préventifs
$queryPlannings = "SELECT COUNT(*) AS nb FROM glpi_planningexternalevents WHERE estPreventif = 1";
$resultPlannings = $DB->query($queryPlannings);
$rowPlanning = $DB->fetchAssoc($resultPlannings);
$nb_plannings = $rowPlanning['nb'] ?? 0;

// Header
Html::header(
    __('Fiches préventives', 'technicianticket'),
    $_SERVER['PHP_SELF'],
    "tools",
    "technicianticket"
);
?>

<!-- Filtre + Recherche -->
<form method="get" style="margin-bottom: 30px; display:flex; align-items:flex-end; gap:10px; flex-wrap: wrap;">
    <div>
        <label><?php echo __('Recherche', 'technicianticket'); ?> :
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                   class="form-control" placeholder="Titre de la fiche...">
        </label>
    </div>
    <div>
        <label><?php echo __('Date début', 'technicianticket'); ?> :
            <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>" 
                   class="form-control">
        </label>
    </div>
    <div>
        <label><?php echo __('Date fin', 'technicianticket'); ?> :
            <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>" 
                   class="form-control">
        </label>
    </div>
    <div>
        <button type="submit" class="btn btn-primary"><?php echo __('Filtrer', 'technicianticket'); ?></button>
    </div>
    <div>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary"><?php echo __('Réinitialiser', 'technicianticket'); ?></a>
    </div>
</form>

<!-- Barre d’actions -->
<div class="firstbloc" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
    <h2 style="margin:0; font-weight:600;">
        <?php echo __('Fiches préventives', 'technicianticket'); ?>
        <span style="background: #2a7ae2; color: #fff; padding:3px 8px; border-radius:12px; font-size:0.9em;">
            <?php echo $totalFiches; ?> / <?php echo $nb_plannings; ?>
        </span>
    </h2>
    <a href="<?php echo $CFG_GLPI['root_doc']; ?>/front/ticket.form.php" 
       class="btn btn-success" style="font-weight:500;">
        ➕ <?php echo __('Créer une fiche d\'intervention', 'technicianticket'); ?>
    </a>
</div>

<table class="tab_cadre_fixe" width="100%" style="margin-top:10px;">
    <thead>
        <tr class="tab_bg_2">
            <th width="5%"><?php echo __('ID', 'technicianticket'); ?></th>
            <th width="30%"><?php echo __('Titre', 'technicianticket'); ?></th>
            <th width="30%"><?php echo __('Planning lié', 'technicianticket'); ?></th>
            <th width="15%"><?php echo __('Date', 'technicianticket'); ?></th>
            <th width="20%"><?php echo __('Statut', 'technicianticket'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $DB->fetchAssoc($resultTickets)) : ?>
            <tr class="tab_bg_1" onmouseover="this.style.backgroundColor='#f0f6ff';" onmouseout="this.style.backgroundColor='';">
                <td class="center"><?php echo $row['id']; ?></td>
                <td>
                    <a href="<?php echo $CFG_GLPI['root_doc']; ?>/front/ticket.form.php?id=<?php echo $row['id']; ?>" 
                       style="color:#2a7ae2; font-weight:500;">
                        <?php echo htmlspecialchars($row['name']); ?>
                    </a>
                </td>
                <td>
                    <?php if ($row['planning_id']) : ?>
                        <a href="<?php echo $CFG_GLPI['root_doc']; ?>/front/planningexternalevent.form.php?id=<?php echo $row['planning_id']; ?>" 
                           style="color:#28a745; font-weight:500;">
                            <?php echo htmlspecialchars($row['planning_name']); ?>
                        </a>
                    <?php else : ?>
                        -
                    <?php endif; ?>
                </td>
                <td class="center"><?php echo Html::convDateTime($row['date']); ?></td>
                <td class="center">
                    <?php
                        $statusColor = match($row['status']) {
                            'closed' => '#28a745',
                            'waiting' => '#ffc107',
                            default => '#6c757d'
                        };
                        echo "<span style='background:$statusColor; color:#fff; padding:3px 8px; border-radius:10px; font-size:0.85em;'>".htmlspecialchars($row['status'])."</span>";
                    ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php
// Pagination en bas
Html::printPager($start, $totalFiches, $_SERVER['PHP_SELF'], $limit);
Html::footer();
?>
