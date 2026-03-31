<?php
include '../includes/db.php';
include '../includes/functions.php';
require_admin();
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $image = null;

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $image);
    }

    if ($titre && $contenu) {
        $stmt = $conn->prepare("INSERT INTO actualites (titre, contenu, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $titre, $contenu, $image);
        $stmt->execute();
        echo "<div class='card'><p style='color:green;'>Actualité ajoutée avec succès.</p></div>";
    } else {
        echo "<div class='card'><p style='color:red;'>Veuillez remplir tous les champs.</p></div>";
    }
}
?>

<div class="card">
  <h2>Ajouter une actualité</h2>
  <form method="post" enctype="multipart/form-data">
    <label>Titre</label>
    <input type="text" name="titre" class="input" required>
    <label>Contenu</label>
    <textarea name="contenu" rows="6" class="input" required></textarea>
    <label>Image (optionnelle)</label>
    <input type="file" name="image" class="input">
    <button type="submit" class="btn btn-primary">Ajouter</button>
  </form>
</div>

<?php include '../includes/footer.php'; ?>
