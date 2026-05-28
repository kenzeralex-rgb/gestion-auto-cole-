<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'crem_stagiaires');

// Créer la connexion
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Définir le charset UTF-8
$conn->set_charset("utf8");

// Créer la base de données si elle n'existe pas
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
$conn->query($sql);

// Sélectionner la base de données
$conn->select_db(DB_NAME);

// Créer les tables si elles n'existent pas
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

    CREATE TABLE IF NOT EXISTS stagiaires (
        id INT PRIMARY KEY AUTO_INCREMENT,
        nom VARCHAR(100) NOT NULL,
        prenom VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        telephone VARCHAR(20),
        date_naissance DATE,
        adresse VARCHAR(255),
        ville VARCHAR(100),
        code_postal VARCHAR(10),
        pays VARCHAR(100),
        diplome VARCHAR(100),
        universite VARCHAR(100),
        domaine_etude VARCHAR(100),
        date_debut DATE NOT NULL,
        date_fin DATE NOT NULL,
        duree_semaines INT,
        departement VARCHAR(100),
        encadrant VARCHAR(100),
        description_poste TEXT,
        statut ENUM('En cours', 'Terminé', 'Annulé') DEFAULT 'En cours',
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS evaluations (
        id INT PRIMARY KEY AUTO_INCREMENT,
        stagiaire_id INT NOT NULL,
        date_evaluation DATE,
        note_competences INT,
        note_adaptation INT,
        note_autonomie INT,
        commentaires TEXT,
        evaluateur VARCHAR(100),
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (stagiaire_id) REFERENCES stagiaires(id) ON DELETE CASCADE
    );
";

$conn->multi_query($create_tables);
while ($conn->more_results()) {
    $conn->next_result();
}

// Insérer un utilisateur admin par défaut
$check_admin = "SELECT * FROM utilisateurs WHERE username='admin'";
$result = $conn->query($check_admin);

if ($result->num_rows == 0) {
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $insert_admin = "INSERT INTO utilisateurs (username, password, email, nom, prenom, role) 
                     VALUES ('admin', '$admin_password', 'admin@cremsolution.com', 'Admin', 'CREM', 'admin')";
    $conn->query($insert_admin);
}

?>
