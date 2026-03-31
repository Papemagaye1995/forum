<?php
include '../includes/db.php';
include '../includes/functions.php';
require_admin();
include '../includes/header.php';

if (!isset($_GET['id'])) {
    echo "<div class='card'><p style='color:red;'>Aucun événement sélectionné.</p></div>";
    include '../includes/footer.php';
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM evenements WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
    echo "<div class='card'><p style='color:red;'>Événement introuvable.</p></div>";
    include '../includes/footer.php';
    exit;
}
$evt = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $lieu = trim($_POST['lieu']);
    $date_event = $_POST['date_event'];
    $description = trim($_POST['description']);
    $image = $evt['image'];

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $image);
        if ($evt['image'] && file_exists("../assets/images/".$evt['image'])) {
            unlink("../assets/images/".$evt['image']);
        }
    }

    $stmtUp = $conn->prepare("UPDATE evenements SET titre=?, lieu=?, date_event=?, description=?, image=? WHERE id=?");
    $stmtUp->bind_param("sssssi", $titre, $lieu, $date_event, $description, $image, $id);
    $stmtUp->execute();

    echo "<div class='card'><p style='color:green;'>Événement mis à jour avec succès.</p></div>";
    $evt['titre']=$titre; $evt['lieu']=$lieu; $evt['date_event']=$date_event; $evt['description']=$description; $evt['image']=$image;
}
?>

<div class="card">
  <h2>Modifier un événement</h2>
  <form method="post" enctype="multipart/form-data">
    <label>Titre</label>
    <input type="text" name="titre" class="input" value="<?= htmlspecialchars($evt['titre']) ?>" required>
    <label>Lieu</label>
    <input type="text" name="lieu" class="input" value="<?= htmlspecialchars($evt['lieu']) ?>" required>
    <label>Date</label>
    <input type="date" name="date_event" class="input" value="<?= htmlspecialchars($evt['date_event']) ?>" required>
    <label>Description</label>
    <textarea name="description" rows="6" class="input"><?= htmlspecialchars($evt['description']) ?></textarea>
    <label>Image actuelle</label>
    <?php if($evt['image']): ?>
      <p><img src="../assets/images/<?= htmlspecialchars($evt['image']) ?>" style="max-width:200px;"></p>
    <?php endif; ?>
    <label>Nouvelle image (optionnelle)</label>
    <input type="file" name="image" class="input">
    <button type="submit" class="btn btn-primary">Mettre à jour</button>
    <a href="evenements_crud.php" class="btn btn-outline">Retour</a>
  </form>
</div>

<?php include '../includes/footer.php'; ?>
