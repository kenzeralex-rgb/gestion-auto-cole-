<?php
require_once 'config/database.php';

// Script d'initialisation des données
// À exécuter une seule fois pour initialiser les utilisateurs de test

$conn = new mysqli('localhost', 'root', '', 'crem_stagiaires');

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$conn->set_charset("utf8");

// Vérifier si les utilisateurs existent déjà
$check = $conn->query("SELECT COUNT(*) as count FROM utilisateurs");
$result = $check->fetch_assoc();

if ($result['count'] == 0) {
    // Créer des utilisateurs de test
    $admin_password = password_hash('admin123', PASSWORD_BCRYPT);
    $stagiaire_password = password_hash('stagiaire123', PASSWORD_BCRYPT);

    $sql = "INSERT INTO utilisateurs (username, password, email, nom, prenom, role) VALUES
            ('admin', '$admin_password', 'admin@cremsolution.com', 'Administrateur', 'CREM', 'admin'),
            ('stagiaire1', '$stagiaire_password', 'stagiaire1@example.com', 'Dupont', 'Jean', 'stagiaire'),
            ('stagiaire2', '$stagiaire_password', 'stagiaire2@example.com', 'Martin', 'Marie', 'stagiaire')";

    if ($conn->query($sql) === TRUE) {
        echo "✓ Utilisateurs de test créés avec succès<br>";
        echo "<strong>Identifiants :</strong><br>";
        echo "Admin - username: <code>admin</code>, password: <code>admin123</code><br>";
        echo "Stagiaire 1 - username: <code>stagiaire1</code>, password: <code>stagiaire123</code><br>";
        echo "Stagiaire 2 - username: <code>stagiaire2</code>, password: <code>stagiaire123</code><br>";
    } else {
        echo "✗ Erreur lors de la création des utilisateurs : " . $conn->error;
    }
} else {
    echo "✓ Les utilisateurs existent déjà dans la base de données";
}

$conn->close();
?>
