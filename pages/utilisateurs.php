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
$message = '';

// Ajouter un utilisateur
if ($_POST['action'] == 'add') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $email = $_POST['email'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $role = $_POST['role'] ?? 'user';
    
    if (empty($username) || empty($password) || empty($email) || empty($nom) || empty($prenom)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'email n'est pas valide.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO utilisateurs (username, password, email, nom, prenom, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $username, $hashed_password, $email, $nom, $prenom, $role);
        
        if ($stmt->execute()) {
            $success = true;
            $message = "Utilisateur ajouté avec succès!";
        } else {
            $error = "Erreur : " . $stmt->error;
        }
    }
}

// Supprimer un utilisateur
if ($_GET['delete'] && $_SESSION['user_id'] != $_GET['delete']) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM utilisateurs WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = true;
        $message = "Utilisateur supprimé avec succès!";
    }
}

// Récupérer tous les utilisateurs
$users_query = $conn->query("SELECT id, username, email, nom, prenom, role, date_creation FROM utilisateurs ORDER BY date_creation DESC");
?>
<?php include '../includes/header.php'; ?>

<div class="container">
    <h2 class="page-title">🔐 Gestion des Utilisateurs</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Formulaire d'ajout -->
    <div class="card">
        <div class="card-title">➕ Ajouter un Nouvel Utilisateur</div>
        
        <form method="POST" action="" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
            <input type="hidden" name="action" value="add">
            
            <div class="form-group">
                <label>Nom d'utilisateur *</label>
                <input type="text" name="username" required placeholder="Ex: jean_dupont">
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required placeholder="Ex: jean@exemple.com">
            </div>
            
            <div class="form-group">
                <label>Prénom *</label>
                <input type="text" name="prenom" required placeholder="Jean">
            </div>
            
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="nom" required placeholder="Dupont">
            </div>
            
            <div class="form-group">
                <label>Mot de passe *</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            
            <div class="form-group">
                <label>Rôle *</label>
                <select name="role">
                    <option value="user">Utilisateur</option>
                    <option value="admin">Administrateur</option>
                </select>
            </div>
            
            <div style="grid-column: 1 / -1;">
                <button type="submit" class="btn btn-primary">Ajouter l'Utilisateur</button>
            </div>
        </form>
    </div>

    <!-- Liste des utilisateurs -->
    <div class="card" style="margin-top: 30px;">
        <div class="card-title">👥 Utilisateurs Actuels</div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nom d'utilisateur</th>
                        <th>Nom Complet</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Date de Création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($users_query->num_rows > 0) {
                        while ($user = $users_query->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                        <td><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></td>
                        <td><a href="mailto:<?php echo htmlspecialchars($user['email']); ?>"><?php echo htmlspecialchars($user['email']); ?></a></td>
                        <td>
                            <span style="padding: 3px 8px; border-radius: 3px; 
                                background-color: <?php echo ($user['role'] == 'admin') ? '#d4edda' : '#d1ecf1'; ?>; 
                                color: <?php echo ($user['role'] == 'admin') ? '#155724' : '#0c5460'; ?>;">
                                <?php echo htmlspecialchars($user['role']); ?>
                            </span>
                        </td>
                        <td><?php echo format_date($user['date_creation']); ?></td>
                        <td>
                            <?php if ($_SESSION['user_id'] != $user['id']): ?>
                            <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur?');">Supprimer</a>
                            <?php else: ?>
                            <span style="color: #999;">Votre compte</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center; color: #999;'>Aucun utilisateur</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
