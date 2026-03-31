<?php
function require_admin() {
    // Démarrer la session si pas déjà active
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Vérifier si l'utilisateur est admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        // Rediriger vers la page de login avec un message d'erreur
        header('Location: ../login.php?err=auth');
        exit;
    }
}
?>
