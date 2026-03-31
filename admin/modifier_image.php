<?php
include '../includes/db.php';
include '../includes/functions.php';
require_admin(); // sécurise l'accès

include '../includes/header.php';

// Vérifier si un ID est passé
if (!isset($_GET['id'])) {
    echo "<div class='card'><p style='color:red;'>Aucune image sélectionnée.</p></div>";
    include '../includes/footer.php';
    exit;
}

$id = intval($_GET['id']);

// Récupérer les infos actuelles de l'image
$stmt = $conn->prepare("SELECT * FROM galeries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    echo "<div class='card'><p style='color:red;'>Image introuvable.</p></div>";
    include '../includes/footer.php';
    exit;
}

$imageData = $result->fetch_assoc();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $legende = trim($_POST['legende']);
    $categorie = trim($_POST['categorie']);
    $newImage = $imageData['image']; // garder l'ancienne par défaut

    // Si une nouvelle image est uploadée
    if (!empty($_FILES['image']['name'])) {
        $newImage = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $newImage);

        // Supprimer l'ancienne image si elle existe
        $oldPath = "../assets/images/" . $imageData['image'];
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // Mise à jour en base
    $stmtUpdate = $conn->prepare("UPDATE galeries SET image = ?, legende = ?, categorie = ? WHERE id = ?");
    $stmtUpdate->bind_param("sssi", $newImage, $legende, $categorie, $id);
    $stmtUpdate->execute();

    echo "<div class='card'><p style='color:green;'>Image mise à jour avec succès.</p></div>";

    // Recharger les nouvelles données
    $imageData['image'] = $newImage;
    $imageData['legende'] = $legende;
    $imageData['categorie'] = $categorie;
}
?>

<div class="card">
  <h2>Modifier une image</h2>
  <form method="post" enctype="multipart/form-data">
    <p><img src="../assets/images/<?= htmlspecialchars($imageData['image']) ?>" alt="Image actuelle" style="max-width:200px;"></p>
    
    <label>Nouvelle image (optionnelle)</label>
    <input type="file" name="image" class="input">

    <label>Légende</label>
    <input type="text" name="legende" class="input" value="<?= htmlspecialchars($imageData['legende']) ?>">

    <label>Catégorie</label>
    <input type="text" name="categorie" class="input" value="<?= htmlspecialchars($imageData['categorie']) ?>">

    <button type="submit" class="btn btn-primary">Mettre à jour</button>
    <a href="galerie_crud.php" class="btn btn-outline">Retour à la galerie</a>
  </form>
</div>

<?php include '../includes/footer.php'; ?>
