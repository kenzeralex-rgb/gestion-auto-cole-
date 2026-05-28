<?php
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>Test de Connexion - CREM Solution</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f5f5f5; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .section { margin: 20px 0; padding: 15px; border-left: 4px solid #667eea; background: #f9f9f9; }
        .ok { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #667eea; color: white; }
        code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
        .btn { padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; margin: 5px; }
        .btn:hover { background: #764ba2; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 Test de Connexion - CREM Solution</h1>";

// Test 1: Vérifier la connexion à la base de données
echo "<div class='section'>
        <h2>1️⃣ Connexion à la Base de Données</h2>";

if ($conn->connect_error) {
    echo "<p class='error'>❌ ERREUR: " . $conn->connect_error . "</p>";
} else {
    echo "<p class='ok'>✓ Connecté à MySQL</p>";
    echo "<p><strong>Base de données:</strong> " . DB_NAME . "</p>";
    echo "<p><strong>Serveur:</strong> " . DB_HOST . "</p>";
}
echo "</div>";

// Test 2: Vérifier si la table utilisateurs existe
echo "<div class='section'>
        <h2>2️⃣ Table 'utilisateurs'</h2>";

$check_table = $conn->query("SHOW TABLES LIKE 'utilisateurs'");
if ($check_table->num_rows > 0) {
    echo "<p class='ok'>✓ La table 'utilisateurs' existe</p>";
    
    // Compter les utilisateurs
    $count = $conn->query("SELECT COUNT(*) as total FROM utilisateurs");
    $result = $count->fetch_assoc();
    echo "<p><strong>Nombre d'utilisateurs:</strong> " . $result['total'] . "</p>";
    
    if ($result['total'] == 0) {
        echo "<p class='warning'>⚠️ ATTENTION: Aucun utilisateur dans la base!</p>";
        echo "<p>Cliquez pour initialiser: <a href='init-data.php' class='btn'>Initialiser les données</a></p>";
    }
} else {
    echo "<p class='error'>❌ La table 'utilisateurs' n'existe pas</p>";
}
echo "</div>";

// Test 3: Lister tous les utilisateurs
echo "<div class='section'>
        <h2>3️⃣ Liste des Utilisateurs en Base de Données</h2>";

$users = $conn->query("SELECT id, username, email, nom, prenom, role FROM utilisateurs");

if ($users->num_rows > 0) {
    echo "<table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Rôle</th>
            </tr>";
    
    while ($user = $users->fetch_assoc()) {
        echo "<tr>
                <td>" . $user['id'] . "</td>
                <td><code>" . $user['username'] . "</code></td>
                <td>" . $user['email'] . "</td>
                <td>" . $user['nom'] . "</td>
                <td>" . $user['prenom'] . "</td>
                <td><strong>" . strtoupper($user['role']) . "</strong></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p class='warning'>⚠️ Aucun utilisateur trouvé. Initialiser les données d'abord.</p>";
}
echo "</div>";

// Test 4: Tester l'authentification manuelle
echo "<div class='section'>
        <h2>4️⃣ Test d'Authentification Manuel</h2>";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['test_username'])) {
    $test_username = $_POST['test_username'];
    $test_password = $_POST['test_password'];
    $test_role = $_POST['test_role'];
    
    echo "<p><strong>Test avec:</strong></p>";
    echo "<ul>
            <li>Username: <code>" . htmlspecialchars($test_username) . "</code></li>
            <li>Mot de passe: <code>**" . str_repeat("*", strlen($test_password)) . "</code></li>
            <li>Rôle attendu: <code>" . htmlspecialchars($test_role) . "</code></li>
          </ul>";
    
    // Chercher l'utilisateur
    $query = "SELECT * FROM utilisateurs WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $test_username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "<p class='ok'>✓ Utilisateur trouvé en base:</p>";
        echo "<ul>
                <li>ID: " . $user['id'] . "</li>
                <li>Username: " . $user['username'] . "</li>
                <li>Rôle en base: <strong>" . $user['role'] . "</strong></li>
                <li>Email: " . $user['email'] . "</li>
              </ul>";
        
        // Vérifier le mot de passe
        if (password_verify($test_password, $user['password'])) {
            echo "<p class='ok'>✓ Le mot de passe est CORRECT</p>";
        } else {
            echo "<p class='error'>❌ Le mot de passe est INCORRECT</p>";
            echo "<p class='warning'>La valeur haché en base: <code>" . substr($user['password'], 0, 20) . "...</code></p>";
        }
        
        // Vérifier le rôle
        if ($user['role'] === $test_role) {
            echo "<p class='ok'>✓ Le rôle correspond</p>";
        } else {
            echo "<p class='warning'>⚠️ Le rôle en base (" . $user['role'] . ") ne correspond pas au rôle attendu (" . $test_role . ")</p>";
        }
    } else {
        echo "<p class='error'>❌ Utilisateur '<code>" . htmlspecialchars($test_username) . "</code>' NON TROUVÉ en base</p>";
    }
    echo "<hr>";
}

echo "<h3>Formulaire de Test</h3>
        <form method='POST' style='background: #f9f9f9; padding: 15px; border-radius: 5px;'>
            <div style='margin-bottom: 10px;'>
                <label><strong>Username:</strong></label><br>
                <input type='text' name='test_username' placeholder='stagiaire1' value='" . htmlspecialchars($_POST['test_username'] ?? '') . "' style='width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;'>
            </div>
            <div style='margin-bottom: 10px;'>
                <label><strong>Mot de passe:</strong></label><br>
                <input type='password' name='test_password' placeholder='stagiaire123' style='width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;'>
            </div>
            <div style='margin-bottom: 10px;'>
                <label><strong>Rôle attendu:</strong></label><br>
                <select name='test_role' style='width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;'>
                    <option value='admin'>Admin</option>
                    <option value='stagiaire' selected>Stagiaire</option>
                </select>
            </div>
            <button type='submit' class='btn'>🔍 Tester</button>
        </form>
</div>";

// Test 5: Suggérer une action
echo "<div class='section'>
        <h2>5️⃣ Actions Recommandées</h2>";

if ($users->num_rows == 0) {
    echo "<p class='warning'>⚠️ Aucun utilisateur en base. Initialisation requise:</p>";
    echo "<a href='init-data.php' class='btn'>Initialiser les Utilisateurs de Test</a>";
} else {
    echo "<p class='ok'>✓ Les utilisateurs sont présents. Vous pouvez vous connecter:</p>";
    echo "<a href='login.php' class='btn'>Aller à la Connexion</a>";
}

echo "</div>";

echo "</div>
    </body>
</html>";

$conn->close();
?>
