<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();
check_auth();

// Vérifier que l'utilisateur est admin
if ($_SESSION['role'] != 'admin') {
    header("Location: ../dashboard.php");
    exit();
}

$success = false;
$error = '';

// Traiter le changement de mot de passe
if ($_POST['action'] == 'change_password') {
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Vérifier l'ancien mot de passe
    $stmt = $conn->prepare("SELECT password FROM utilisateurs WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if (!password_verify($old_password, $user['password'])) {
        $error = "L'ancien mot de passe est incorrect.";
    } elseif (empty($new_password) || empty($confirm_password)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif ($new_password != $confirm_password) {
        $error = "Les nouveaux mots de passe ne correspondent pas.";
    } elseif (strlen($new_password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE utilisateurs SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_password, $_SESSION['user_id']);
        if ($stmt->execute()) {
            $success = true;
            $_POST = [];
        } else {
            $error = "Erreur lors de la mise à jour.";
        }
    }
}

// Récupérer les statistiques générales
$total_stagiaires = $conn->query("SELECT COUNT(*) as total FROM stagiaires")->fetch_assoc()['total'];
$total_utilisateurs = $conn->query("SELECT COUNT(*) as total FROM utilisateurs")->fetch_assoc()['total'];
$total_evaluations = $conn->query("SELECT COUNT(*) as total FROM evaluations")->fetch_assoc()['total'];

// Obtenir la taille de la base de données
$db_size = $conn->query("SELECT 
    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size 
    FROM information_schema.TABLES 
    WHERE table_schema = DATABASE()")->fetch_assoc()['size'] ?? 0;
?>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2 class="page-title">⚙️ Paramètres et Configuration</h2>

    <?php if ($success): ?>
        <div class="alert alert-success">Mot de passe changé avec succès!</div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Statistiques de base de données -->
    <div class="card">
        <div class="card-title">📊 Statistiques de la Base de Données</div>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_stagiaires; ?></div>
                <div class="stat-label">Stagiaires</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);">
                <div class="stat-number"><?php echo $total_utilisateurs; ?></div>
                <div class="stat-label">Utilisateurs</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);">
                <div class="stat-number"><?php echo $total_evaluations; ?></div>
                <div class="stat-label">Évaluations</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #fd7e14 0%, #e86000 100%);">
                <div class="stat-number"><?php echo $db_size; ?> MB</div>
                <div class="stat-label">Taille BD</div>
            </div>
        </div>
    </div>

    <!-- Information du Système -->
    <div class="card">
        <div class="card-title">🖥️ Information du Système</div>
        
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 15px; font-weight: bold; width: 200px;">Nom du Serveur</td>
                <td style="padding: 15px;"><?php echo htmlspecialchars($_SERVER['SERVER_NAME']); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 15px; font-weight: bold;">Software Serveur</td>
                <td style="padding: 15px;"><?php echo htmlspecialchars($_SERVER['SERVER_SOFTWARE']); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 15px; font-weight: bold;">Version PHP</td>
                <td style="padding: 15px;"><?php echo phpversion(); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 15px; font-weight: bold;">Répertoire Document</td>
                <td style="padding: 15px;"><?php echo htmlspecialchars($_SERVER['DOCUMENT_ROOT']); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 15px; font-weight: bold;">Base de Données</td>
                <td style="padding: 15px;"><?php echo DB_NAME; ?> (MySQL)</td>
            </tr>
            <tr>
                <td style="padding: 15px; font-weight: bold;">Date et Heure</td>
                <td style="padding: 15px;"><?php echo date('d/m/Y H:i:s'); ?></td>
            </tr>
        </table>
    </div>

    <!-- Changement de mot de passe -->
    <div class="card">
        <div class="card-title">🔒 Changer Mon Mot de Passe</div>
        
        <form method="POST" action="" style="max-width: 500px;">
            <input type="hidden" name="action" value="change_password">
            
            <div class="form-group">
                <label>Ancien mot de passe *</label>
                <input type="password" name="old_password" required placeholder="••••••••">
            </div>
            
            <div class="form-group">
                <label>Nouveau mot de passe *</label>
                <input type="password" name="new_password" required placeholder="••••••••" minlength="6">
            </div>
            
            <div class="form-group">
                <label>Confirmer le mot de passe *</label>
                <input type="password" name="confirm_password" required placeholder="••••••••" minlength="6">
            </div>
            
            <button type="submit" class="btn btn-primary">Changer le Mot de Passe</button>
        </form>
    </div>

    <!-- Maintenance -->
    <div class="card">
        <div class="card-title">🔧 Maintenance</div>
        
        <div style="padding: 20px; background: #f8f9fa; border-radius: 5px; margin-bottom: 20px;">
            <p><strong>⚠️ Actions de Maintenance (Admin uniquement)</strong></p>
            <p style="color: #666; margin: 10px 0;">Attention : Ces actions peuvent affecter les données. Effectuez une sauvegarde avant de continuer.</p>
        </div>
        
        <div class="btn-group">
            <button class="btn btn-warning" onclick="if(confirm('Êtes-vous sûr? Cette action réinitialisera tous les statuts des stagiaires terminés.')) location.href='#';">🔄 Réinitialiser les Statuts</button>
            <button class="btn btn-info" onclick="alert('Exportation de la sauvegarde...');">💾 Exporter la Sauvegarde</button>
            <button class="btn btn-secondary" onclick="alert('Voir les logs du système...');">📋 Voir les Logs</button>
        </div>
    </div>

    <!-- À propos -->
    <div class="card" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white;">
        <div class="card-title" style="color: white;">ℹ️ À Propos de CREM Solution</div>
        
        <p><strong>Version :</strong> 1.0.0</p>
        <p><strong>Application :</strong> Système de Gestion des Stagiaires</p>
        <p><strong>Développé :</strong> CREM Solution 2026</p>
        <p><strong>Support :</strong> Pour toute assistance, contactez l'administrateur.</p>
        <p style="margin-top: 20px; opacity: 0.9;">&copy; 2026 CREM Solution. Tous droits réservés.</p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
