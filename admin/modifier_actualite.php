<?php
include '../includes/db.php';
include '../includes/functions.php';
require_admin();
include '../includes/header.php';

if (!isset($_GET['id'])) {
    echo "<div class='card'><p style='color:red;'>Aucune actualité sélectionnée.</p></div>";
    include '../includes/footer.php';
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM actualites WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
    echo "<div class='card'><p style='color:red;'>Actualité introuvable.</p></div>";
    include '../includes/footer.php';
    exit;
}
$actu = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $image = $actu['image'];

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $image);
        if ($actu['image'] && file_exists("../assets/images/".$actu['image'])) {
            unlink("../assets/images/".$actu['image']);
        }
    }

    $stmtUp = $conn->prepare("UPDATE actualites SET titre=?, contenu=?, image=? WHERE id=?");
    $stmtUp->bind_param("sssi", $titre, $contenu, $image, $id);
    $stmtUp->execute();

    echo "<div class='card'><p style='color:green;'>Actualité mise à jour avec succès.</p></div>";
    $actu['titre'] = $titre; $actu['contenu'] = $contenu; $actu['image'] = $image;
}
?>

<div class="card">
  <h2>Modifier une actualité</h2>
  <form method="post" enctype="multipart/form-data">
    <label>Titre</label>
    <input type="text" name="titre" class="input" value="<?= htmlspecialchars($actu['titre']) ?>" required>
    <label>Contenu</label>
    <textarea name="contenu" rows="6" class="input" required><?= htmlspecialchars($actu['contenu']) ?></textarea>
    <label>Image actuelle</label>
    <?php if($actu['image']): ?>
      <p><img src="../assets/images/<?= htmlspecialchars($actu['image']) ?>" style="max-width:200px;"></p>
    <?php endif; ?>
    <label>Nouvelle image (optionnelle)</label>
    <input type="file" name="image" class="input">
    <button type="submit" class="btn btn-primary">Mettre à jour</button>
    <a href="actualites_crud.php" class="btn btn-outline">Retour</a>
  </form>
</div>

<?php include '../includes/footer.php'; ?>
