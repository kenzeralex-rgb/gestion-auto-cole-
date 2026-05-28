<?php
require_once 'config/database.php';

// Supprimer les anciens utilisateurs s'ils existent
$conn->query("DELETE FROM utilisateurs");

// Créer les utilisateurs de test
$admin_password = password_hash('admin123', PASSWORD_BCRYPT);
$stagiaire_password = password_hash('stagiaire123', PASSWORD_BCRYPT);

$sql = "INSERT INTO utilisateurs (username, password, email, nom, prenom, role) VALUES
        ('admin', '$admin_password', 'admin@cremsolution.com', 'Administrateur', 'CREM', 'admin'),
        ('stagiaire1', '$stagiaire_password', 'stagiaire1@example.com', 'Dupont', 'Jean', 'stagiaire'),
        ('stagiaire2', '$stagiaire_password', 'stagiaire2@example.com', 'Martin', 'Marie', 'stagiaire')";

if ($conn->query($sql) === TRUE) {
    echo "✓ Utilisateurs créés avec succès!<br><br>";
    echo "<strong>Identifiants de test :</strong><br>";
    echo "Admin: admin / admin123<br>";
    echo "Stagiaire 1: stagiaire1 / stagiaire123<br>";
    echo "Stagiaire 2: stagiaire2 / stagiaire123<br><br>";
    
    // Vérifier les données
    $result = $conn->query('SELECT id, username, role FROM utilisateurs ORDER BY id');
    echo "<strong>Utilisateurs en base :</strong><br>";
    while ($row = $result->fetch_assoc()) {
        echo "ID: {$row['id']}, Username: {$row['username']}, Role: {$row['role']}<br>";
    }
} else {
    echo "✗ Erreur : " . $conn->error;
}

$conn->close();
?>