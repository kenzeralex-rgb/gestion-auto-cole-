<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();
check_auth();

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: stagiaires.php");
    exit();
}

$stagiaire = get_stagiaire($id, $conn);

if (!$stagiaire) {
    header("Location: stagiaires.php");
    exit();
}

// Supprimer le stagiaire
if (delete_stagiaire($id, $conn)) {
    header("Location: stagiaires.php?message=deleted");
    exit();
} else {
    header("Location: voir_stagiaire.php?id=" . urlencode($id) . "&error=delete_failed");
    exit();
}
?>
