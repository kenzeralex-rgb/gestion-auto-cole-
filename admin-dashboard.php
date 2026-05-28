<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

session_start();
check_admin_auth();

// Obtenir les statistiques
$total_stagiaires = $conn->query("SELECT COUNT(*) as total FROM stagiaires")->fetch_assoc()['total'];
$stagiaires_en_cours = $conn->query("SELECT COUNT(*) as total FROM stagiaires WHERE statut = 'En cours'")->fetch_assoc()['total'];
$stagiaires_termines = $conn->query("SELECT COUNT(*) as total FROM stagiaires WHERE statut = 'Terminé'")->fetch_assoc()['total'];
$stagiaires_annules = $conn->query("SELECT COUNT(*) as total FROM stagiaires WHERE statut = 'Annulé'")->fetch_assoc()['total'];

// Obtenir les utilisateurs
$total_utilisateurs = $conn->query("SELECT COUNT(*) as total FROM utilisateurs")->fetch_assoc()['total'];
$total_admins = $conn->query("SELECT COUNT(*) as total FROM utilisateurs WHERE role = 'admin'")->fetch_assoc()['total'];

// Obtenir les stagiaires récents
$recent_stagiaires = $conn->query("SELECT * FROM stagiaires ORDER BY date_creation DESC LIMIT 5");

// Obtenir les stagiaires par département
$dept_query = $conn->query("SELECT departement, COUNT(*) as count FROM stagiaires GROUP BY departement LIMIT 10");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - CREM Solution</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #1e3c72;
            --secondary: #2a5298;
            --accent: #00a8e8;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #17a2b8;
            --light: #f8f9fa;
            --dark: #333;
            --border: #dee2e6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light);
            color: var(--dark);
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .navbar-menu a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            padding: 8px 12px;
            transition: all 0.3s;
            border-radius: 5px;
        }

        .navbar-menu a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .user-dropdown {
            position: relative;
        }

        .user-dropdown > a {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            color: var(--dark);
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            min-width: 200px;
            display: none;
            z-index: 1000;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-menu a,
        .dropdown-menu button {
            display: block;
            width: 100%;
            padding: 12px 20px;
            border: none;
            background: none;
            text-align: left;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.2s;
        }

        .dropdown-menu a:hover,
        .dropdown-menu button:hover {
            background: var(--light);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .page-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 30px;
            color: var(--primary);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            border-left: 5px solid var(--primary);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .stat-card.success {
            border-left-color: var(--success);
        }

        .stat-card.info {
            border-left-color: var(--info);
        }

        .stat-card.danger {
            border-left-color: var(--danger);
        }

        .stat-card.warning {
            border-left-color: var(--warning);
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: #666;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px;
            font-size: 18px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header a {
            color: white;
            text-decoration: none;
            font-size: 12px;
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 10px;
            border-radius: 3px;
            transition: all 0.2s;
        }

        .card-header a:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .card-body {
            padding: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .table th {
            background: var(--light);
            border-bottom: 2px solid var(--border);
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: var(--primary);
        }

        .table td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
        }

        .table tbody tr:hover {
            background: var(--light);
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            color: white;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--primary);
        }

        .btn-primary:hover {
            background: var(--secondary);
        }

        .btn-success {
            background: var(--success);
        }

        .btn-danger {
            background: var(--danger);
        }

        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .action-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.2s;
            text-align: center;
            justify-content: center;
            font-weight: 500;
        }

        .action-link:hover {
            transform: translateX(5px);
            box-shadow: 0 3px 10px rgba(30, 60, 114, 0.2);
        }

        .chart-container {
            height: 300px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <i class="fas fa-graduation-cap"></i>
                CREM Solution - Admin
            </div>
            <div class="navbar-menu">
                <a href="admin-dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="pages/stagiaires.php"><i class="fas fa-list"></i> Stagiaires</a>
                <a href="pages/utilisateurs.php"><i class="fas fa-users"></i> Utilisateurs</a>
                <a href="pages/rapports.php"><i class="fas fa-chart-bar"></i> Rapports</a>
                <a href="pages/parametres.php"><i class="fas fa-cog"></i> Paramètres</a>
                
                <div class="user-dropdown">
                    <a href="javascript:void(0)" onclick="toggleDropdown()">
                        <i class="fas fa-user-circle"></i>
                        <?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-menu" id="dropdownMenu">
                        <a href="pages/profile.php"><i class="fas fa-user"></i> Mon Profil</a>
                        <a href="pages/parametres.php"><i class="fas fa-cog"></i> Paramètres</a>
                        <button onclick="logout()"><i class="fas fa-sign-out-alt"></i> Déconnexion</button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <h1 class="page-title"><i class="fas fa-tachometer-alt"></i> Tableau de Bord</h1>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_stagiaires; ?></div>
                <div class="stat-label">Total des Stagiaires</div>
            </div>
            <div class="stat-card success">
                <div class="stat-number"><?php echo $stagiaires_en_cours; ?></div>
                <div class="stat-label">Stages en Cours</div>
            </div>
            <div class="stat-card info">
                <div class="stat-number"><?php echo $stagiaires_termines; ?></div>
                <div class="stat-label">Stages Terminés</div>
            </div>
            <div class="stat-card danger">
                <div class="stat-number"><?php echo $stagiaires_annules; ?></div>
                <div class="stat-label">Stages Annulés</div>
            </div>
            <div class="stat-card warning">
                <div class="stat-number"><?php echo $total_utilisateurs; ?></div>
                <div class="stat-label">Utilisateurs</div>
            </div>
            <div class="stat-card" style="border-left-color: #6f42c1;">
                <div class="stat-number"><?php echo $total_admins; ?></div>
                <div class="stat-label">Administrateurs</div>
            </div>
        </div>

        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- Recent Interns -->
            <div class="card">
                <div class="card-header">
                    <span>Stagiaires Récemment Ajoutés</span>
                    <a href="pages/stagiaires.php">Voir tous →</a>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Statut</th>
                                <th>Date Ajout</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($stagiaire = $recent_stagiaires->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($stagiaire['nom'] . ' ' . $stagiaire['prenom']); ?></strong></td>
                                <td>
                                    <?php
                                    $status = $stagiaire['statut'];
                                    if ($status === 'En cours') {
                                        echo '<span class="status-badge badge-success">En cours</span>';
                                    } elseif ($status === 'Terminé') {
                                        echo '<span class="status-badge badge-info">Terminé</span>';
                                    } else {
                                        echo '<span class="status-badge badge-danger">Annulé</span>';
                                    }
                                    ?>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($stagiaire['date_creation'])); ?></td>
                                <td>
                                    <a href="pages/voir_stagiaire.php?id=<?php echo $stagiaire['id']; ?>" class="action-btn btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <span>Actions Rapides</span>
                </div>
                <div class="card-body">
                    <div class="quick-actions">
                        <a href="pages/ajouter_stagiaire.php" class="action-link">
                            <i class="fas fa-plus"></i> Ajouter Stagiaire
                        </a>
                        <a href="pages/utilisateurs.php" class="action-link">
                            <i class="fas fa-user-plus"></i> Nouvel Utilisateur
                        </a>
                        <a href="pages/rapports.php" class="action-link">
                            <i class="fas fa-download"></i> Générer Rapport
                        </a>
                        <a href="pages/parametres.php" class="action-link">
                            <i class="fas fa-cog"></i> Paramètres
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Department Statistics -->
        <div class="card">
            <div class="card-header">
                <span>Stagiaires par Département</span>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Département</th>
                            <th>Nombre de Stagiaires</th>
                            <th>Pourcentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total = $conn->query("SELECT COUNT(*) as total FROM stagiaires")->fetch_assoc()['total'];
                        while ($dept = $dept_query->fetch_assoc()): 
                            $percentage = $total > 0 ? round(($dept['count'] / $total) * 100, 1) : 0;
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($dept['departement']); ?></strong></td>
                            <td><?php echo $dept['count']; ?></td>
                            <td>
                                <div style="width: 100%; background: #e9ecef; border-radius: 3px; height: 20px; position: relative;">
                                    <div style="width: <?php echo $percentage; ?>%; background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%); height: 100%; border-radius: 3px; transition: width 0.3s;"></div>
                                    <span style="position: absolute; top: 2px; left: 5px; font-size: 12px; font-weight: bold; color: var(--dark);"><?php echo $percentage; ?>%</span>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('dropdownMenu');
            dropdown.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('dropdownMenu');
            const userDropdown = document.querySelector('.user-dropdown');
            if (!userDropdown.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        });

        function logout() {
            if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                window.location.href = 'logout.php';
            }
        }
    </script>
</body>
</html>
