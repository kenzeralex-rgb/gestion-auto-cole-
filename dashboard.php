<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

session_start();
check_auth();

// Obtenir les statistiques
$total_stagiaires = $conn->query("SELECT COUNT(*) as total FROM stagiaires")->fetch_assoc()['total'];
$stagiaires_en_cours = $conn->query("SELECT COUNT(*) as total FROM stagiaires WHERE statut = 'En cours'")->fetch_assoc()['total'];
$stagiaires_termines = $conn->query("SELECT COUNT(*) as total FROM stagiaires WHERE statut = 'Terminé'")->fetch_assoc()['total'];
$stagiaires_annules = $conn->query("SELECT COUNT(*) as total FROM stagiaires WHERE statut = 'Annulé'")->fetch_assoc()['total'];

// Obtenir les stagiaires récents
$recent_stagiaires = $conn->query("SELECT * FROM stagiaires ORDER BY date_creation DESC LIMIT 5");

// Obtenir les stagiaires en cours par département
$dept_query = $conn->query("SELECT departement, COUNT(*) as count FROM stagiaires WHERE statut = 'En cours' GROUP BY departement");
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h2 class="page-title">Tableau de Bord</h2>
    
    <!-- Statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_stagiaires; ?></div>
            <div class="stat-label">Total des Stagiaires</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);">
            <div class="stat-number"><?php echo $stagiaires_en_cours; ?></div>
            <div class="stat-label">En Cours</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #17a2b8 0%, #0c5460 100%);">
            <div class="stat-number"><?php echo $stagiaires_termines; ?></div>
            <div class="stat-label">Terminés</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%);">
            <div class="stat-number"><?php echo $stagiaires_annules; ?></div>
            <div class="stat-label">Annulés</div>
        </div>
    </div>

    <!-- Contenu du tableau de bord -->
    <div class="dashboard-grid">
        <!-- Stagiaires récents -->
        <div class="card">
            <div class="card-title">Stagiaires Récemment Ajoutés</div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prenom</th>
                            <th>Email</th>
                            <th>Date d'ajout</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $recent_stagiaires->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nom']); ?></td>
                            <td><?php echo htmlspecialchars($row['prenom']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo format_date($row['date_creation']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Stagiaires par département -->
        <div class="card">
            <div class="card-title">Stagiaires par Département (En cours)</div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Département</th>
                            <th>Nombre</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($dept_query->num_rows > 0) {
                            while ($row = $dept_query->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['departement'] ?? 'Non spécifié'); ?></td>
                            <td><?php echo $row['count']; ?></td>
                        </tr>
                        <?php 
                            endwhile;
                        } else {
                            echo "<tr><td colspan='2' style='text-align: center; color: #999;'>Aucun stagiaire</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="card">
        <div class="card-title">⚡ Actions Rapides</div>
        <div class="btn-group">
            <a href="pages/ajouter_stagiaire.php" class="btn btn-primary">➕ Ajouter un Stagiaire</a>
            <a href="pages/stagiaires.php" class="btn btn-secondary">👥 Voir Tous les Stagiaires</a>
            <a href="pages/stagiaires.php?statut=En%20cours" class="btn btn-success">🟢 En Cours</a>
            <a href="pages/rapports.php" class="btn btn-info">📊 Voir les Rapports</a>
        </div>
    </div>

    <!-- Informations Utilisateur -->
    <div class="card">
        <div class="card-title">👤 Profil Utilisateur</div>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 12px; font-weight: bold; width: 150px;">Nom complet</td>
                <td style="padding: 12px;"><?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 12px; font-weight: bold;">Nom d'utilisateur</td>
                <td style="padding: 12px;"><?php echo htmlspecialchars($_SESSION['username']); ?></td>
            </tr>
            <tr>
                <td style="padding: 12px; font-weight: bold;">Rôle</td>
                <td style="padding: 12px;">
                    <span style="padding: 3px 10px; border-radius: 3px; background: <?php echo ($_SESSION['role'] == 'admin') ? '#d4edda' : '#d1ecf1'; ?>; color: <?php echo ($_SESSION['role'] == 'admin') ? '#155724' : '#0c5460'; ?>;">
                        <?php echo htmlspecialchars(ucfirst($_SESSION['role'])); ?>
                    </span>
                </td>
            </tr>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
