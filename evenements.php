<?php
$page_title = 'Événements';
include 'includes/db.php';
include 'includes/header.php';
?>
<div class="card"><h2>Calendrier des événements</h2></div>
<?php
$res = $conn->query("SELECT * FROM evenements ORDER BY date_event DESC");
while($e = $res->fetch_assoc()){   // ouverture de la boucle
  echo "<div class='card'>";
  echo "<h3 style='color:#0b5ed7;'>".htmlspecialchars($e['titre'])."</h3>";
  
  // Affichage image réduite si disponible
  if (!empty($e['image'])) {
    echo "<img class='public-img' src='assets/images/".htmlspecialchars($e['image'])."' alt='image'>";
  }
  
  echo "<p><strong style='color:#084298;'>Lieu:</strong> ".htmlspecialchars($e['lieu'])." — <strong>Date:</strong> ".htmlspecialchars($e['date_event'])."</p>";
  echo "<p>".nl2br(htmlspecialchars($e['description']))."</p>";
  echo "</div>";
}   // fermeture de la boucle while
include 'includes/footer.php';
