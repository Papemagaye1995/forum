<?php
$page_title = 'Actualités';
include 'includes/db.php';
include 'includes/header.php';
?>
<div class="card"><h2>Toutes les actualités</h2></div>
<?php
$res = $conn->query("SELECT * FROM actualites ORDER BY date_publication DESC");
while($a = $res->fetch_assoc()){
  echo "<div class='card'>";
  echo "<h3 style='color:#0b5ed7;'>".htmlspecialchars($a['titre'])."</h3>";
  if (!empty($a['image'])) {
    echo "<img class='public-img' src='assets/images/".htmlspecialchars($a['image'])."' alt='image'>";
  }
  echo "<p>".nl2br(htmlspecialchars($a['contenu']))."</p>";
  echo "<small style='color:#555;'>Publié le ".$a['date_publication']."</small>";
  echo "</div>";
}
include 'includes/footer.php';
