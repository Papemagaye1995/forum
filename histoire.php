<?php
include 'includes/db.php';
include 'includes/header.php';

// Récupérer tous les contenus historiques (ordre chronologique)
$res = $conn->query("SELECT * FROM histoire ORDER BY id ASC");
?>

<div class="card" style="text-align:center;">
  <h2 style="color:#0b5ed7;">📖 Notre histoire</h2>
  <p>Découvrez l’évolution du mouvement au fil du temps.</p>
</div>

<style>
/* Timeline style */
.timeline {
  position: relative;
  margin: 40px 0;
  padding: 0;
}
.timeline::before {
  content: '';
  position: absolute;
  left: 50%;
  top: 0;
  bottom: 0;
  width: 4px;
  background: #0b5ed7;
  transform: translateX(-50%);
}
.timeline-item {
  position: relative;
  width: 45%;
  padding: 20px;
  background: #f9f9f9;
  border-radius: 8px;
  margin: 40px 0;
}
.timeline-item.left {
  left: 0;
}
.timeline-item.right {
  left: 55%;
}
.timeline-item img {
  max-width: 200px;
  height: auto;
  margin-bottom: 10px;
  border-radius: 6px;
}
.timeline-item h3 {
  color: #084298;
  margin-top: 0;
}
.timeline-date {
  position: absolute;
  top: 20px;
  left: 50%;
  transform: translateX(-50%);
  background: #0b5ed7;
  color: #fff;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 14px;
  font-weight: bold;
}

/* ✅ Responsive : sur mobile, tout en colonne */
@media screen and (max-width: 768px) {
  .timeline::before {
    left: 20px; /* ligne bleue à gauche */
  }
  .timeline-item {
    width: calc(100% - 40px);
    left: 40px !important; /* toutes les cartes alignées à gauche */
  }
  .timeline-date {
    left: 40px;
    transform: none;
    margin-bottom: 10px;
  }
}
</style>

<div class="timeline">
<?php
if ($res && $res->num_rows > 0) {
  $i = 0;
  while($h = $res->fetch_assoc()){
    $side = ($i % 2 == 0) ? "left" : "right"; // alterne gauche/droite
    echo "<div class='timeline-item $side'>";
    // Affiche la date si elle existe
    if (!empty($h['date'])) {
      echo "<div class='timeline-date'>".htmlspecialchars($h['date'])."</div>";
    }
    echo "<h3>".htmlspecialchars($h['titre'])."</h3>";
    if (!empty($h['image'])) {
      echo "<img src='assets/images/".htmlspecialchars($h['image'])."' alt='Image histoire'>";
    }
    echo "<p>".nl2br(htmlspecialchars($h['contenu']))."</p>";
    echo "</div>";
    $i++;
  }
} else {
  echo "<div class='card'><p style='color:#555;'>Aucun contenu historique disponible pour le moment.</p></div>";
}
?>
</div>

<?php include 'includes/footer.php'; ?>
