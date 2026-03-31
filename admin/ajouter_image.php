<?php
include '../includes/db.php';
include '../includes/functions.php';
require_admin();
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $legende = trim($_POST['legende']);
    $categorie = trim($_POST['categorie']);
    $image = null;

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $image);
    }

    if ($image) {
        $stmt = $conn->prepare("INSERT INTO galeries (image, legende, categorie) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $image, $legende, $categorie);
        $stmt->execute();
        echo "<div class='card'><p style='color:green;'>Image ajoutée avec succès.</p></div>";
    } else {
        echo "<div class='card'><p style='color:red;'>Veuillez sélectionner une image.</p></div>";
    }
}
?>

<div class="card">
  <h2>Ajouter une image à la galerie</h2>
  <form method="post" enctype="multipart/form-data">
    <label>Image</label>
    <input type="file" name="image" class="input" required>
    <label>Légende</label>
    <input type="text" name="legende" class="input">
    <label>Catégorie</label>
    <input type="text" name="categorie" class="input">
    <button type="submit" class="btn btn-primary">Ajouter</button>
  </form>
</div>

<?php include '../includes/footer.php'; ?>
