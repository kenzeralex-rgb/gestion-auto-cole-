<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();
check_auth();

// Récupérer les statistiques
$stats = [];
$stats['total'] = $conn->query("SELECT COUNT(*) as total FROM stagiaires")->fetch_assoc()['total'];
$stats['en_cours'] = $conn->query("SELECT COUNT(*) as total FROM stagiaires WHERE statut = 'En cours'")->fetch_assoc()['total'];
$stats['termines'] = $conn->query("SELECT COUNT(*) as total FROM stagiaires WHERE statut = 'Terminé'")->fetch_assoc()['total'];
$stats['annules'] = $conn->query("SELECT COUNT(*) as total FROM stagiaires WHERE statut = 'Annulé'")->fetch_assoc()['total'];

// Durée moyenne des stages
$duree_query = $conn->query("SELECT AVG(DATEDIFF(date_fin, date_debut)) as avg_duree FROM stagiaires WHERE statut = 'Terminé'");
$duree_result = $duree_query->fetch_assoc();
$stats['duree_moyenne'] = round($duree_result['avg_duree'] ?? 0);

// Universités les plus représentées
$univ_query = $conn->query("SELECT universite, COUNT(*) as count FROM stagiaires GROUP BY universite ORDER BY count DESC LIMIT 5");

// Départements avec le plus de stagiaires
$dept_query = $conn->query("SELECT departement, COUNT(*) as count FROM stagiaires GROUP BY departement ORDER BY count DESC LIMIT 5");

// Mois avec le plus de stagiaires ajoutés (cette année)
$mois_query = $conn->query("SELECT DATE_FORMAT(date_creation, '%Y-%m') as mois, COUNT(*) as count FROM stagiaires WHERE YEAR(date_creation) = YEAR(NOW()) GROUP BY mois ORDER BY mois");
?>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2 class="page-title">📊 Rapports et Statistiques</h2>

    <!-- Résumé Exécutif -->
    <div class="card">
        <div class="card-title">📈 Résumé Exécutif</div>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total']; ?></div>
                <div class="stat-label">Total Stagiaires</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);">
                <div class="stat-number"><?php echo $stats['en_cours']; ?></div>
                <div class="stat-label">En Cours</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #17a2b8 0%, #0c5460 100%);">
                <div class="stat-number"><?php echo $stats['termines']; ?></div>
                <div class="stat-label">Terminés</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%);">
                <div class="stat-number"><?php echo $stats['annules']; ?></div>
                <div class="stat-label">Annulés</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #fd7e14 0%, #e86000 100%);">
                <div class="stat-number"><?php echo $stats['duree_moyenne']; ?></div>
                <div class="stat-label">Durée Moyenne (jours)</div>
            </div>
        </div>
    </div>

    <div class="dashboard-grid">
        <!-- Top 5 Universités -->
        <div class="card">
            <div class="card-title">🎓 Top 5 Universités</div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Université</th>
                            <th>Nombre de Stagiaires</th>
                            <th>Pourcentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($univ_query->num_rows > 0) {
                            while ($row = $univ_query->fetch_assoc()): 
                                $percentage = ($stats['total'] > 0) ? round(($row['count'] / $stats['total']) * 100, 1) : 0;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['universite'] ?? 'Non spécifié'); ?></td>
                            <td><?php echo $row['count']; ?></td>
                            <td><div class="progress-bar" style="width: <?php echo $percentage; ?>%; background: linear-gradient(90deg, #1e3c72, #2a5298);"><span><?php echo $percentage; ?>%</span></div></td>
                        </tr>
                        <?php 
                            endwhile;
                        } else {
                            echo "<tr><td colspan='3' style='text-align: center; color: #999;'>Aucune donnée</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top 5 Départements -->
        <div class="card">
            <div class="card-title">🏢 Top 5 Départements</div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Département</th>
                            <th>Nombre de Stagiaires</th>
                            <th>Pourcentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($dept_query->num_rows > 0) {
                            while ($row = $dept_query->fetch_assoc()): 
                                $percentage = ($stats['total'] > 0) ? round(($row['count'] / $stats['total']) * 100, 1) : 0;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['departement'] ?? 'Non spécifié'); ?></td>
                            <td><?php echo $row['count']; ?></td>
                            <td><div class="progress-bar" style="width: <?php echo $percentage; ?>%; background: linear-gradient(90deg, #fd7e14, #e86000);"><span><?php echo $percentage; ?>%</span></div></td>
                        </tr>
                        <?php 
                            endwhile;
                        } else {
                            echo "<tr><td colspan='3' style='text-align: center; color: #999;'>Aucune donnée</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Stagiaires ajoutés ce mois -->
    <div class="card">
        <div class="card-title">📅 Stagiaires Ajoutés par Mois (Cette année)</div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Mois</th>
                        <th>Nombre</th>
                        <th>Graphique</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $max_count = 1;
                    $mois_data = [];
                    if ($mois_query->num_rows > 0) {
                        while ($row = $mois_query->fetch_assoc()) {
                            $mois_data[] = $row;
                            $max_count = max($max_count, $row['count']);
                        }
                    }
                    
                    if (count($mois_data) > 0) {
                        foreach ($mois_data as $row):
                            $percentage = ($max_count > 0) ? ($row['count'] / $max_count) * 100 : 0;
                            $mois_fr = [
                                '01' => 'Janvier', '02' => 'Février', '03' => 'Mars', '04' => 'Avril',
                                '05' => 'Mai', '06' => 'Juin', '07' => 'Juillet', '08' => 'Août',
                                '09' => 'Septembre', '10' => 'Octobre', '11' => 'Novembre', '12' => 'Décembre'
                            ];
                            $mois_num = substr($row['mois'], 5, 2);
                            $mois_name = $mois_fr[$mois_num] ?? 'Inconnu';
                    ?>
                    <tr>
                        <td><?php echo $mois_name; ?></td>
                        <td><strong><?php echo $row['count']; ?></strong></td>
                        <td><div class="progress-bar" style="width: <?php echo $percentage; ?>%; background: linear-gradient(90deg, #17a2b8, #0c5460);"><span></span></div></td>
                    </tr>
                    <?php 
                        endforeach;
                    } else {
                        echo "<tr><td colspan='3' style='text-align: center; color: #999;'>Aucune donnée</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Options d'export -->
    <div class="card">
        <div class="card-title">💾 Télécharger les Rapports</div>
        <div class="btn-group">
            <button class="btn btn-primary" onclick="exportTableToCSV('stagiaires.csv')">📥 Exporter Stagiaires (CSV)</button>
            <button class="btn btn-secondary" onclick="exportTableToCSV('rapport_complet.pdf')">📄 Rapport Complet (PDF)</button>
            <button class="btn btn-info" onclick="window.print()">🖨️ Imprimer</button>
        </div>
    </div>
</div>

<style>
.progress-bar {
    display: inline-block;
    height: 20px;
    border-radius: 3px;
    color: white;
    font-size: 12px;
    line-height: 20px;
    text-align: center;
    min-width: 30px;
    margin: 0 10px;
}

@media print {
    .btn-group, .search-box, .navbar {
        display: none;
    }
}
</style>

<script>
function exportTableToCSV(filename) {
    if (filename.includes('pdf')) {
        alert('Pour télécharger en PDF, utilisez l\'option d\'impression (Ctrl+P) et sélectionnez "Enregistrer en PDF"');
        return;
    }
    
    const table = document.querySelector('table');
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        let csvRow = [];
        const cells = row.querySelectorAll('td, th');
        cells.forEach(cell => {
            csvRow.push('"' + cell.textContent.trim() + '"');
        });
        csv.push(csvRow.join(','));
    });
    
    const csvContent = 'data:text/csv;charset=utf-8,' + csv.join('\n');
    const link = document.createElement('a');
    link.setAttribute('href', encodeURI(csvContent));
    link.setAttribute('download', filename);
    link.click();
}
</script>

<?php include '../includes/footer.php'; ?>
