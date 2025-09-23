function togglePlanningSelect() {
    var select = document.getElementById('dropdown_estPreventif');
    var row = document.getElementById('row_planning_select');
    if (row) {
        row.style.display = (select.value == '1') ? 'table-row' : 'none';
    }
}

// Exécution automatique au chargement de la page
document.addEventListener("DOMContentLoaded", function() {
    togglePlanningSelect();
});
