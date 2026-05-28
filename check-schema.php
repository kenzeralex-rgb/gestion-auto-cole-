<?php
require_once 'config/database.php';

// Vérifier la structure de la table
echo "<strong>Structure de la table utilisateurs:</strong><br>";
$result = $conn->query("DESCRIBE utilisateurs");
while ($row = $result->fetch_assoc()) {
    echo "{$row['Field']}: {$row['Type']}, Null: {$row['Null']}, Default: {$row['Default']}<br>";
}

echo "<br><strong>Contenu actuel:</strong><br>";
$result = $conn->query('SELECT * FROM utilisateurs');
while ($row = $result->fetch_assoc()) {
    echo "ID: {$row['id']}, Username: {$row['username']}, Role: '{$row['role']}', Email: {$row['email']}<br>";
}

$conn->close();
?>