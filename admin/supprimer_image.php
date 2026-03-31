<?php
include '../includes/db.php';
include '../includes/functions.php';
require_admin(); // sécurise l'accès

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Récupérer le nom du fichier image avant suppression
    $stmt = $conn->prepare("SELECT image FROM galeries WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $row = $result->fetch_assoc()) {
        $imageFile = $row['image'];

        // Supprimer l'image du dossier si elle existe
        $filePath = "../assets/images/" . $imageFile;
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Supprimer l'entrée dans la base
        $stmtDel = $conn->prepare("DELETE FROM galeries WHERE id = ?");
        $stmtDel->bind_param("i", $id);
        $stmtDel->execute();
    }
}

// Retour à la galerie admin
header("Location: galerie_crud.php");
exit;
?>
