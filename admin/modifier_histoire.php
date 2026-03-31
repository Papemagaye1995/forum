<?php
include '../includes/db.php';
include '../includes/functions.php';
require_admin();
include '../includes/header.php';

// Vérifier si un ID est fourni
if (!isset($_GET['id'])) {
    echo "<div class='card'><p style='color:red;'>Aucun contenu sélectionné.</p></div>";
    include '../includes/footer.php';
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM histoire WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$h = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $date = $_POST['date'];
    $contenu = trim($_POST['contenu']);
    $image = $h['image'];

    // Upload nouvelle image si fournie
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $image);

        // Supprimer l’ancienne image si elle existe
        if ($h['image'] && file_exists("../assets/images/".$h['image'])) {
            unlink("../assets/images/".$h['image']);
        }
    }

    // Mise à jour en base
    $stmtUp = $conn->prepare("UPDATE histoire SET titre=?, date=?, contenu=?, image=? WHERE id=?");
    $stmtUp->bind_param("ssssi", $titre, $date, $contenu, $image, $id);
    $stmtUp->execute();

    echo "<div class='card'><p style='color:green;'>Contenu mis à jour avec succès.</p></div>";

    // Mettre à jour les données affichées
    $h['titre']=$titre; 
    $h['date']=$date; 
    $h['contenu']=$contenu; 
    $h['image']=$image;
}
?>

<div class="card">
  <h2>Modifier un contenu historique</h2>
  <form method="post" enctype="multipart/form-data">
    <label>Titre</label>
    <input type="text" name="titre" class="input" value="<?= htmlspecialchars($h['titre']) ?>" required>

    <label>Date</label>
    <input type="date" name="date" class="input" value="<?= htmlspecialchars($h['date']) ?>" required>

    <label>Contenu</label>
    <textarea name="contenu" rows="6" class="input" required><?= htmlspecialchars($h['contenu']) ?></textarea>

    <?php if($h['image']): ?>
      <p>Image actuelle :</p>
      <img src="../assets/images/<?= htmlspecialchars($h['image']) ?>" style="max-width:200px;">
    <?php endif; ?>

    <label>Nouvelle image (optionnelle)</label>
    <input type="file" name="image" class="input">

    <button type="submit" class="btn btn-primary">Mettre à jour</button>
    <a href="histoire_crud.php" class="btn btn-outline">Retour</a>
  </form>
</div>

<?php include '../includes/footer.php'; ?>
