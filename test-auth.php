<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Vérifier les utilisateurs
$result = $conn->query('SELECT id, username, role, password FROM utilisateurs');
echo "=== Utilisateurs en base de données ===\n";
while ($row = $result->fetch_assoc()) {
    echo "ID: {$row['id']}, Username: {$row['username']}, Role: {$row['role']}\n";
}

// Tester l'authentification
echo "\n=== Test d'authentification stagiaire1 ===\n";
$username = 'stagiaire1';
$password = 'stagiaire123';
$login_type = 'stagiaire';

$result = $conn->query("SELECT * FROM utilisateurs WHERE username = '$username'");
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "Utilisateur trouvé: {$user['username']} ({$user['role']})\n";
    echo "Password hash: {$user['password']}\n";
    echo "Vérification password_verify: " . (password_verify($password, $user['password']) ? 'OK' : 'FAIL') . "\n";
    echo "Rôle correspond: " . ($user['role'] === $login_type ? 'OK' : 'FAIL (role: ' . $user['role'] . ', attendu: ' . $login_type . ')') . "\n";
} else {
    echo "Utilisateur NOT trouvé\n";
}

$conn->close();
?>