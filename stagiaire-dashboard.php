<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

session_start();
check_stagiaire_auth();

// Récupérer l'ID du stagiaire connecté (si c'est un stagiaire)
// Pour l'instant on affiche tous les stagiaires
// À adapter selon votre système de liaison utilisateur-stagiaire

// Obtenir les statistiques
$total_stagiaires = $conn->query("SELECT COUNT(*) as total FROM stagiaires")->fetch_assoc()['total'];
$stagiaires_en_cours = $conn->query("SELECT COUNT(*) as total FROM stagiaires WHERE statut = 'En cours'")->fetch_assoc()['total'];
$stagiaires_termines = $conn->query("SELECT COUNT(*) as total FROM stagiaires WHERE statut = 'Terminé'")->fetch_assoc()['total'];

// Obtenir les stagiaires récents
$recent_stagiaires = $conn->query("SELECT * FROM stagiaires ORDER BY date_creation DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace - CREM Solution</title>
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .page-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
            color: var(--primary);
        }

        .page-subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .welcome-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .welcome-card h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .welcome-card p {
            font-size: 14px;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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
            text-align: center;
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

        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 13px;
            color: #666;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px;
            font-size: 18px;
            font-weight: bold;
        }

        .card-body {
            padding: 20px;
        }

        .info-box {
            background: #e7f3ff;
            border-left: 4px solid var(--info);
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .info-box strong {
            color: var(--primary);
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

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondary);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .quick-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 20px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s;
            text-align: center;
        }

        .quick-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(30, 60, 114, 0.2);
        }

        .quick-link i {
            font-size: 28px;
        }

        .quick-link span {
            font-size: 13px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <i class="fas fa-graduation-cap"></i>
                CREM Solution
            </div>
            <div class="navbar-menu">
                <a href="stagiaire-dashboard.php"><i class="fas fa-home"></i> Accueil</a>
                <a href="pages/stagiaires.php"><i class="fas fa-list"></i> Stagiaires</a>
                
                <div class="user-dropdown">
                    <a href="javascript:void(0)" onclick="toggleDropdown()">
                        <i class="fas fa-user-circle"></i>
                        <?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-menu" id="dropdownMenu">
                        <a href="pages/profile.php"><i class="fas fa-user"></i> Mon Profil</a>
                        <button onclick="logout()"><i class="fas fa-sign-out-alt"></i> Déconnexion</button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-card">
            <h2><i class="fas fa-wave-hand"></i> Bienvenue <?php echo htmlspecialchars($_SESSION['prenom']); ?>!</h2>
            <p>Consultez vos informations de stage et les autres stagiaires du programme.</p>
        </div>

        <h1 class="page-title">Mon Espace Stagiaire</h1>
        <p class="page-subtitle">Gestion de votre stage et informations</p>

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
        </div>

        <!-- Quick Links -->
        <div class="card">
            <div class="card-header">Actions Rapides</div>
            <div class="card-body">
                <div class="quick-links">
                    <a href="pages/profile.php" class="quick-link">
                        <i class="fas fa-user"></i>
                        <span>Mon Profil</span>
                    </a>
                    <a href="pages/stagiaires.php" class="quick-link">
                        <i class="fas fa-list"></i>
                        <span>Tous les Stagiaires</span>
                    </a>
                    <a href="pages/rapports.php" class="quick-link">
                        <i class="fas fa-file-pdf"></i>
                        <span>Mon Rapport</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Interns -->
        <div class="card">
            <div class="card-header">
                <span>Stagiaires du Programme</span>
            </div>
            <div class="card-body">
                <div class="info-box">
                    <i class="fas fa-info-circle"></i> <strong>Informations:</strong> Consultez les profils des autres stagiaires du programme CREM Solution.
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nom Complet</th>
                            <th>Email</th>
                            <th>Statut</th>
                            <th>Département</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($stagiaire = $recent_stagiaires->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($stagiaire['nom'] . ' ' . $stagiaire['prenom']); ?></strong></td>
                            <td><?php echo htmlspecialchars($stagiaire['email']); ?></td>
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
                            <td><?php echo htmlspecialchars($stagiaire['departement']); ?></td>
                            <td>
                                <a href="pages/voir_stagiaire.php?id=<?php echo $stagiaire['id']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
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
