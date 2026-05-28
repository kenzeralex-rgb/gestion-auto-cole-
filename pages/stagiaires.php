<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();
check_auth();

$search = $_GET['search'] ?? '';
$statut = $_GET['statut'] ?? '';

// Récupérer les stagiaires
if (!empty($search)) {
    $stagiaires = search_stagiaires($search, $conn);
} else {
    $stagiaires = get_all_stagiaires($conn);
    
    // Filtrer par statut si demandé
    if (!empty($statut)) {
        $stagiaires = array_filter($stagiaires, function($s) use ($statut) {
            return $s['statut'] == $statut;
        });
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2 class="page-title">Liste des Stagiaires</h2>

    <!-- Recherche et filtrage -->
    <div class="search-box">
        <form method="GET" action="">
            <div class="search-container">
                <input type="text" name="search" placeholder="Rechercher un stagiaire..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary">Rechercher</button>
                <?php if (!empty($search) || !empty($statut)): ?>
                    <a href="stagiaires.php" class="btn btn-secondary">Réinitialiser</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Filtres de statut -->
    <div class="btn-group">
        <a href="stagiaires.php" class="btn <?php echo empty($statut) ? 'btn-primary' : 'btn-secondary'; ?>">Tous (<?php echo count($stagiaires); ?>)</a>
        <a href="stagiaires.php?statut=En%20cours" class="btn <?php echo $statut == 'En cours' ? 'btn-primary' : 'btn-secondary'; ?>">En Cours</a>
        <a href="stagiaires.php?statut=Terminé" class="btn <?php echo $statut == 'Terminé' ? 'btn-primary' : 'btn-secondary'; ?>">Terminés</a>
        <a href="stagiaires.php?statut=Annulé" class="btn <?php echo $statut == 'Annulé' ? 'btn-primary' : 'btn-secondary'; ?>">Annulés</a>
    </div>

    <!-- Options d'affichage et d'export -->
    <div style="margin: 20px 0; display: flex; gap: 10px; justify-content: space-between;">
        <div>
            <select onchange="location.href=this.value" style="padding: 8px 12px; border-radius: 5px; border: 1px solid #ddd;">
                <option value="">--- Trier par ---</option>
                <option value="stagiaires.php?sort=nom">Nom (A-Z)</option>
                <option value="stagiaires.php?sort=date">Date d'ajout (Plus récent)</option>
                <option value="stagiaires.php?sort=universite">Université</option>
            </select>
        </div>
        <div>
            <button class="btn btn-info" onclick="exportToCSV()">📥 Exporter CSV</button>
            <button class="btn btn-warning" onclick="window.print()">🖨️ Imprimer</button>
        </div>
    </div>

    <!-- Tableau des stagiaires -->
    <div class="table-container" style="margin-top: 20px;">
        <?php if (count($stagiaires) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Email</th>
                        <th>Universite</th>
                        <th>Periode</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stagiaires as $stagiaire): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($stagiaire['nom']); ?></td>
                        <td><?php echo htmlspecialchars($stagiaire['prenom']); ?></td>
                        <td><?php echo htmlspecialchars($stagiaire['email']); ?></td>
                        <td><?php echo htmlspecialchars($stagiaire['universite'] ?? '-'); ?></td>
                        <td><?php echo format_date($stagiaire['date_debut']) . ' - ' . format_date($stagiaire['date_fin']); ?></td>
                        <td>
                            <span style="padding: 5px 10px; border-radius: 3px; 
                                background-color: <?php 
                                    echo ($stagiaire['statut'] == 'En cours') ? '#d4edda' : 
                                         (($stagiaire['statut'] == 'Terminé') ? '#d1ecf1' : '#f8d7da');
                                ?>; 
                                color: <?php 
                                    echo ($stagiaire['statut'] == 'En cours') ? '#155724' : 
                                         (($stagiaire['statut'] == 'Terminé') ? '#0c5460' : '#721c24');
                                ?>;">
                                <?php echo htmlspecialchars($stagiaire['statut']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="voir_stagiaire.php?id=<?php echo $stagiaire['id']; ?>" class="btn btn-secondary btn-small">Voir</a>
                                <a href="modifier_stagiaire.php?id=<?php echo $stagiaire['id']; ?>" class="btn btn-warning btn-small">Modifier</a>
                                <a href="supprimer_stagiaire.php?id=<?php echo $stagiaire['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Êtes-vous sûr?');">Supprimer</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="padding: 40px; text-align: center; color: #999;">
                <p>Aucun stagiaire trouvé.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Bouton d'ajout -->
    <div style="margin-top: 30px; text-align: center;">
        <a href="ajouter_stagiaire.php" class="btn btn-primary">+ Ajouter un Nouveau Stagiaire</a>
    </div>
</div>

<style>
@media print {
    .search-box, .btn-group, select, button:not(.no-print) {
        display: none;
    }
    table {
        font-size: 12px;
    }
}
</style>

<script>
function exportToCSV() {
    const table = document.querySelector('table');
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        let csvRow = [];
        const cells = row.querySelectorAll('td, th');
        cells.forEach((cell, index) => {
            // Ignorer la colonne Actions
            if (index < cells.length - 1) {
                csvRow.push('"' + cell.textContent.trim() + '"');
            }
        });
        csv.push(csvRow.join(','));
    });
    
    const csvContent = 'data:text/csv;charset=utf-8,' + csv.join('\n');
    const link = document.createElement('a');
    link.setAttribute('href', encodeURI(csvContent));
    link.setAttribute('download', 'stagiaires_' + new Date().getTime() + '.csv');
    link.click();
}
</script>

<?php include '../includes/footer.php'; ?>
