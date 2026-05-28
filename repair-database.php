<?php
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>Réparation Base de Données</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f5f5f5; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .success { color: #28a745; font-weight: bold; padding: 10px; background: #d4edda; border-left: 4px solid #28a745; margin: 10px 0; border-radius: 4px; }
        .info { color: #004085; font-weight: bold; padding: 10px; background: #d1ecf1; border-left: 4px solid #0c5460; margin: 10px 0; border-radius: 4px; }
        .warning { color: #856404; padding: 10px; background: #fff3cd; border-left: 4px solid #ffc107; margin: 10px 0; border-radius: 4px; }
        code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
        .btn { padding: 12px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; margin: 10px 5px 10px 0; font-size: 14px; }
        .btn:hover { background: #764ba2; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #667eea; color: white; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔧 Réparation de la Base de Données</h1>";

// Étape 1: Vérifier la base de données
echo "<div class='info'>
        ℹ️ <strong>Étape 1:</strong> Vérification de la connexion...
        </div>";

if ($conn->connect_error) {
    die("<div class='warning'>❌ ERREUR CRITIQUE: Impossible de se connecter à MySQL. " . $conn->connect_error . "</div>");
}

echo "<div class='success'>✓ Connexion à MySQL réussie</div>";

// Étape 2: Créer les tables si elles n'existent pas
echo "<div class='info'>
        ℹ️ <strong>Étape 2:</strong> Vérification des tables...
        </div>";

$create_tables = "
    CREATE TABLE IF NOT EXISTS utilisateurs (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100) NOT NULL,
        nom VARCHAR(100) NOT NULL,
        prenom VARCHAR(100) NOT NULL,
        role ENUM('admin', 'stagiaire') DEFAULT 'stagiaire',
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
";

if ($conn->query($create_tables) === TRUE) {
    echo "<div class='success'>✓ Table 'utilisateurs' vérifiée/créée</div>";
} else {
    echo "<div class='warning'>⚠️ Erreur: " . $conn->error . "</div>";
}

// Étape 3: Vider et réinitialiser les utilisateurs
echo "<div class='info'>
        ℹ️ <strong>Étape 3:</strong> Nettoyage et initialisation des utilisateurs...
        </div>";

// Supprimer tous les utilisateurs existants
$conn->query("DELETE FROM utilisateurs");
echo "<div class='success'>✓ Anciens utilisateurs supprimés</div>";

// Créer les nouveaux utilisateurs avec les bonnes valeurs de rôle
$admin_password = password_hash('admin123', PASSWORD_BCRYPT);
$stagiaire_password = password_hash('stagiaire123', PASSWORD_BCRYPT);

$users_data = [
    ['admin', $admin_password, 'admin@cremsolution.com', 'Administrateur', 'CREM', 'admin'],
    ['stagiaire1', $stagiaire_password, 'stagiaire1@example.com', 'Dupont', 'Jean', 'stagiaire'],
    ['stagiaire2', $stagiaire_password, 'stagiaire2@example.com', 'Martin', 'Marie', 'stagiaire'],
];

foreach ($users_data as $user) {
    $insert = $conn->prepare("INSERT INTO utilisateurs (username, password, email, nom, prenom, role) VALUES (?, ?, ?, ?, ?, ?)");
    $insert->bind_param("ssssss", $user[0], $user[1], $user[2], $user[3], $user[4], $user[5]);
    
    if ($insert->execute()) {
        echo "<div class='success'>✓ Utilisateur '<code>" . htmlspecialchars($user[0]) . "</code>' créé avec rôle '<code>" . $user[5] . "</code>'</div>";
    } else {
        echo "<div class='warning'>⚠️ Erreur création " . htmlspecialchars($user[0]) . ": " . $conn->error . "</div>";
    }
}

// Étape 4: Vérification finale
echo "<div class='info'>
        ℹ️ <strong>Étape 4:</strong> Vérification finale...
        </div>";

$verify = $conn->query("SELECT id, username, email, role FROM utilisateurs ORDER BY id");

if ($verify->num_rows > 0) {
    echo "<div class='success'>✓ " . $verify->num_rows . " utilisateurs trouvés en base</div>";
    
    echo "<table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Rôle</th>
            </tr>";
    
    while ($user = $verify->fetch_assoc()) {
        echo "<tr>
                <td>" . $user['id'] . "</td>
                <td><code>" . $user['username'] . "</code></td>
                <td>" . $user['email'] . "</td>
                <td><strong>" . strtoupper($user['role']) . "</strong></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<div class='warning'>❌ Aucun utilisateur trouvé - quelque chose s'est mal passé</div>";
}

// Résumé des identifiants
echo "<div style='background: #f0f4f8; padding: 20px; border-radius: 8px; margin-top: 30px; border-left: 4px solid #667eea;'>
        <h2>✅ Réparation Complète!</h2>
        <p>Les utilisateurs suivants peuvent maintenant se connecter:</p>
        
        <div style='background: white; padding: 15px; border-radius: 5px; margin: 10px 0;'>
            <h3>👨‍💼 Administrateur</h3>
            <p><strong>Username:</strong> <code style='font-size: 14px; padding: 3px 6px;'>admin</code></p>
            <p><strong>Mot de passe:</strong> <code style='font-size: 14px; padding: 3px 6px;'>admin123</code></p>
        </div>
        
        <div style='background: white; padding: 15px; border-radius: 5px; margin: 10px 0;'>
            <h3>👨‍🎓 Stagiaire 1</h3>
            <p><strong>Username:</strong> <code style='font-size: 14px; padding: 3px 6px;'>stagiaire1</code></p>
            <p><strong>Mot de passe:</strong> <code style='font-size: 14px; padding: 3px 6px;'>stagiaire123</code></p>
        </div>
        
        <div style='background: white; padding: 15px; border-radius: 5px; margin: 10px 0;'>
            <h3>👩‍🎓 Stagiaire 2</h3>
            <p><strong>Username:</strong> <code style='font-size: 14px; padding: 3px 6px;'>stagiaire2</code></p>
            <p><strong>Mot de passe:</strong> <code style='font-size: 14px; padding: 3px 6px;'>stagiaire123</code></p>
        </div>
        
        <div style='margin-top: 20px;'>
            <a href='login.php' class='btn'>🚀 Aller à la Connexion</a>
            <a href='test-connexion.php' class='btn'>🔍 Tester la Connexion</a>
        </div>
    </div>
</div>
</body>
</html>";

$conn->close();
?>
