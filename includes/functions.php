<?php
// Fonctions utilitaires

// Fonction de connexion utilisateur améliorée avec type de login
function authenticate_user($username, $password, $login_type, $conn) {
    // Chercher l'utilisateur par username d'abord (sans vérification de rôle)
    $query = "SELECT * FROM utilisateurs WHERE username = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        return false; // Erreur de préparation
    }
    
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Vérifier le mot de passe avec password_verify
        if (password_verify($password, $user['password'])) {
            // Vérifier que le rôle correspond
            if ($user['role'] === $login_type) {
                // Succès: l'utilisateur existe, le mot de passe est correct, et le rôle correspond
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['prenom'] = $user['prenom'];
                $_SESSION['email'] = $user['email'];
                return true;
            } else {
                // Mot de passe correct, mais rôle ne correspond pas
                // Exemple: utilisateur 'stagiaire1' essaie de se connecter comme 'admin'
                return false;
            }
        } else {
            // Mot de passe incorrect
            return false;
        }
    }
    
    // Utilisateur non trouvé
    return false;
}

// Fonction de connexion utilisateur (compatibilité)
function login_user($username, $password, $conn) {
    $query = "SELECT * FROM utilisateurs WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['email'] = $user['email'];
            return true;
        }
    }
    return false;
}

// Fonction de vérification d'authentification
function check_auth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

// Fonction de vérification de rôle administrateur
function check_admin_auth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    if ($_SESSION['role'] !== 'admin') {
        header("Location: stagiaire-dashboard.php");
        exit();
    }
}

// Fonction de vérification de rôle stagiaire
function check_stagiaire_auth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    if ($_SESSION['role'] !== 'stagiaire' && $_SESSION['role'] !== 'admin') {
        header("Location: login.php");
        exit();
    }
}

// Fonction de déconnexion
function logout_user() {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Fonction pour obtenir tous les stagiaires
function get_all_stagiaires($conn) {
    $query = "SELECT * FROM stagiaires ORDER BY date_creation DESC";
    $result = $conn->query($query);
    $stagiaires = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $stagiaires[] = $row;
        }
    }
    return $stagiaires;
}

// Fonction pour obtenir un stagiaire par ID
function get_stagiaire($id, $conn) {
    $query = "SELECT * FROM stagiaires WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Fonction pour ajouter un stagiaire
function add_stagiaire($data, $conn) {
    $query = "INSERT INTO stagiaires (nom, prenom, email, telephone, date_naissance, adresse, 
              ville, code_postal, pays, diplome, universite, domaine_etude, 
              date_debut, date_fin, departement, encadrant, description_poste, statut) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($query);
    
    // Calculer la durée en semaines
    $date_debut = new DateTime($data['date_debut']);
    $date_fin = new DateTime($data['date_fin']);
    $duree_semaines = $date_debut->diff($date_fin)->days / 7;
    
    $stmt->bind_param(
        "ssssssssssssssssss",
        $data['nom'],
        $data['prenom'],
        $data['email'],
        $data['telephone'],
        $data['date_naissance'],
        $data['adresse'],
        $data['ville'],
        $data['code_postal'],
        $data['pays'],
        $data['diplome'],
        $data['universite'],
        $data['domaine_etude'],
        $data['date_debut'],
        $data['date_fin'],
        $data['departement'],
        $data['encadrant'],
        $data['description_poste'],
        $data['statut']
    );
    
    return $stmt->execute();
}

// Fonction pour mettre à jour un stagiaire
function update_stagiaire($id, $data, $conn) {
    $query = "UPDATE stagiaires SET nom=?, prenom=?, email=?, telephone=?, date_naissance=?, 
              adresse=?, ville=?, code_postal=?, pays=?, diplome=?, universite=?, domaine_etude=?, 
              date_debut=?, date_fin=?, departement=?, encadrant=?, description_poste=?, statut=? 
              WHERE id=?";
    
    $stmt = $conn->prepare($query);
    
    $stmt->bind_param(
        "ssssssssssssssssssi",
        $data['nom'],
        $data['prenom'],
        $data['email'],
        $data['telephone'],
        $data['date_naissance'],
        $data['adresse'],
        $data['ville'],
        $data['code_postal'],
        $data['pays'],
        $data['diplome'],
        $data['universite'],
        $data['domaine_etude'],
        $data['date_debut'],
        $data['date_fin'],
        $data['departement'],
        $data['encadrant'],
        $data['description_poste'],
        $data['statut'],
        $id
    );
    
    return $stmt->execute();
}

// Fonction pour supprimer un stagiaire
function delete_stagiaire($id, $conn) {
    $query = "DELETE FROM stagiaires WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

// Fonction pour rechercher des stagiaires
function search_stagiaires($search_term, $conn) {
    $search_term = "%$search_term%";
    $query = "SELECT * FROM stagiaires WHERE 
              nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR 
              universite LIKE ? OR domaine_etude LIKE ?
              ORDER BY date_creation DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssss", $search_term, $search_term, $search_term, $search_term, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $stagiaires = [];
    while ($row = $result->fetch_assoc()) {
        $stagiaires[] = $row;
    }
    return $stagiaires;
}

// Fonction pour formater une date
function format_date($date) {
    if (empty($date)) return "";
    return date('d/m/Y', strtotime($date));
}

// Fonction pour calculer la durée
function calculate_duration($date_debut, $date_fin) {
    $debut = new DateTime($date_debut);
    $fin = new DateTime($date_fin);
    $duree = $debut->diff($fin)->days;
    return $duree . " jours (" . floor($duree / 7) . " semaines)";
}

?>
