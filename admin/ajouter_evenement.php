<?php
include '../includes/db.php';
include '../includes/functions.php';
require_admin();
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $lieu = trim($_POST['lieu']);
    $date_event = $_POST['date_event'];
    $description = trim($_POST['description']);
    $image = null;

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $image);
    }

    if ($titre && $lieu && $date_event) {
        $stmt = $conn->prepare("INSERT INTO evenements (titre, lieu, date_event, description, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $titre, $lieu, $date_event, $description, $image);
        $stmt->execute();
        echo "<div class='card'><p style='color:green;'>Événement ajouté avec succès.</p></div>";
    } else {
        echo "<div class='card'><p style='color:red;'>Veuillez remplir tous les champs obligatoires.</p></div>";
    }
}
?>

<div class="card">
  <h2>Ajouter un événement</h2>
  <form method="post" enctype="multipart/form-data">
    <label>Titre</label>
    <input type="text" name="titre" class="input" required>
    <label>Lieu</label>
    <input type="text" name="lieu" class="input" required>
    <label>Date</label>
    <input type="date" name="date_event" class="input" required>
    <label>Description</label>
    <textarea name="description" rows="6" class="input"></textarea>
    <label>Image (optionnelle)</label>
    <input type="file" name="image" class="input">
    <button type="submit" class="btn btn-primary">Ajouter</button>
  </form>
</div>

<?php include '../includes/footer.php'; ?>
