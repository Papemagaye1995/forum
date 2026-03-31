<?php
// Démarrage de la session uniquement si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Paramètres de connexion
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "forum_de_la_jeunesse_libérale"; // ← nom corrigé

// Connexion à MySQL
$conn = new mysqli($host, $user, $pass, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Erreur de connexion à la base de données : " . $conn->connect_error);
}

// Définir l'encodage UTF-8
$conn->set_charset("utf8");
?>
