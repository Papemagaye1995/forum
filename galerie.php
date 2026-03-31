<?php
$page_title = 'Galerie';
include 'includes/db.php';
include 'includes/header.php';
?>
<div class="card"><h2>Galerie d’images</h2></div>
<div class="grid">
<?php
$res = $conn->query("SELECT * FROM galeries ORDER BY uploaded_at DESC");
while($g = $res->fetch_assoc()){
  echo "<div class='card'>";
  echo "<img class='public-img' src='assets/images/".htmlspecialchars($g['image'])."' alt='".htmlspecialchars($g['legende'])."'>";
  echo "<p style='color:#084298;font-weight:bold;text-align:center;'>".htmlspecialchars($g['legende'])."</p>";
  echo "<small style='color:#555;display:block;text-align:center;'>Catégorie: ".htmlspecialchars($g['categorie'])." — Ajouté le ".$g['uploaded_at']."</small>";
  echo "</div>";
}
?>
</div>
<?php include 'includes/footer.php'; ?>
