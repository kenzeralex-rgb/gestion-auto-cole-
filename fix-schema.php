<?php
require_once 'config/database.php';

// Corriger la structure de la table - changer l'ENUM
$sql = "ALTER TABLE utilisateurs MODIFY role ENUM('admin','stagiaire') DEFAULT 'stagiaire'";

if ($conn->query($sql) === TRUE) {
    echo "✓ Table modifiée avec succès!<br><br>";
    
    // Maintenant mettre à jour les données
    $sql2 = "UPDATE utilisateurs SET role = 'stagiaire' WHERE role = '' OR role IS NULL";
    $conn->query($sql2);
    
    echo "✓ Utilisateurs mis à jour!<br><br>";
    
    // Vérifier les données
    $result = $conn->query('SELECT id, username, role, email FROM utilisateurs');
    echo "<strong>Utilisateurs après correction:</strong><br>";
    while ($row = $result->fetch_assoc()) {
        echo "ID: {$row['id']}, Username: {$row['username']}, Role: {$row['role']}, Email: {$row['email']}<br>";
    }
} else {
    echo "✗ Erreur : " . $conn->error;
}

$conn->close();
?>