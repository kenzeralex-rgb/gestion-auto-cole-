<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

session_start();

// Si l'utilisateur est déjà connecté, le rediriger vers son dashboard approprié
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin-dashboard.php");
    } else {
        header("Location: stagiaire-dashboard.php");
    }
    exit();
}

// Rediriger vers login.php
header("Location: login.php");
exit();
?>
