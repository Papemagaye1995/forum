<?php
include __DIR__ . '/includes/config.php'; // connexion DB

// Pagination pour les publicités (cartes)
$pubs_per_page = 6;
$page   = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $pubs_per_page;

$total_pubs_res = $conn->query("SELECT COUNT(*) AS total FROM publicites");
$total_pubs     = $total_pubs_res ? intval($total_pubs_res->fetch_assoc()['total']) : 0;
$total_pages    = max(1, ceil($total_pubs / $pubs_per_page));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Forum de la Jeunesse Libérale</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{font-family:Arial,sans-serif;margin:0;background:#f0f2f5;display:flex;flex-direction:column;min-height:100vh;}
.navbar-custom{background:#0b5ed7;}
.navbar-custom .nav-link{color:#fff;font-weight:bold;}
.navbar-custom .nav-link:hover{background:#084298;border-radius:6px;}
.section{flex:1;max-width:1000px;margin:40px auto;background:#fff;padding:30px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
h2{color:#0b5ed7;margin-bottom:20px;}
.gallery{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:20px;}
.gallery img{width:100%;height:auto;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1);}
.article{margin-bottom:20px;}
.article img{max-width:200px;border-radius:6px;margin-top:10px;}
.event{margin-bottom:20px;}
.event img{max-width:200px;border-radius:6px;margin-top:10px;}
footer{background:#0b5ed7;color:#fff;text-align:center;padding:20px;margin-top:auto;}
footer a{color:#ffc107;text-decoration:none;}
footer a:hover{text-decoration:underline;}
</style>
</head>
<body>

<!-- Barre de navigation -->
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container-fluid">
    <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="index.php">
      <img src="assets/images/logo.jpg" alt="Logo" style="height:150px;margin-right:10px;">
      Forum de la Jeunesse Libérale
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?section=actualites">Actualités</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?section=evenements">Événements</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?section=galerie">Galerie</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/login.php">Connexion Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Contenu dynamique -->
<div class="section">
<?php
$section = $_GET['section'] ?? 'accueil';

if ($section === 'accueil') {
    echo "<h2>Bienvenue sur le site du Forum de la Jeunesse Libérale</h2>";
    echo "<p>Découvrez nos actualités, événements et galerie. Utilisez la barre de navigation pour explorer.</p>";

    // Carrousel Publicités (texte sous l'image)
    $pubs_carousel = $conn->query("SELECT * FROM publicites ORDER BY created_at DESC LIMIT 5");
    if ($pubs_carousel && $pubs_carousel->num_rows > 0) {
        echo '<div id="pubCarousel" class="carousel slide mt-4" data-bs-ride="carousel">';

        // Indicateurs
        echo '<div class="carousel-indicators">';
        for($i=0;$i<$pubs_carousel->num_rows;$i++){
            echo '<button type="button" data-bs-target="#pubCarousel" data-bs-slide-to="'.$i.'" '.($i==0?'class="active"':'').'></button>';
        }
        echo '</div>';

        // Slides
        echo '<div class="carousel-inner">';
        $active = true;
        $pubs_carousel->data_seek(0);
        while($row = $pubs_carousel->fetch_assoc()){
            echo '<div class="carousel-item '.($active?'active':'').'">';
            echo '<img src="'.htmlspecialchars($row['image_url']).'" class="d-block w-100" style="max-height:250px;object-fit:contain;" alt="Pub">';
            echo '<div class="p-3 text-center">';
            echo '<h5>'.htmlspecialchars($row['titre']).'</h5>';
            echo '<p>'.htmlspecialchars($row['description']).'</p>';
            echo '</div>';
            echo '</div>';
            $active = false;
        }
        echo '</div>';

        // Contrôles
        echo '<button class="carousel-control-prev" type="button" data-bs-target="#pubCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>';
        echo '<button class="carousel-control-next" type="button" data-bs-target="#pubCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>';

        echo '</div>';
    }

    // Publicités en cartes avec pagination
    $pubs_cards = $conn->query("SELECT * FROM publicites ORDER BY created_at DESC LIMIT $pubs_per_page OFFSET $offset");
    if ($pubs_cards && $pubs_cards->num_rows > 0) {
        echo '<h3 class="mt-5">Toutes nos publicités</h3>';
        echo '<div class="row">';
        while($row = $pubs_cards->fetch_assoc()){
            echo '<div class="col-md-4 mb-4">';
            echo '<div class="card h-100 shadow-sm">';
            if(!empty($row['image_url'])){
                echo '<img src="'.htmlspecialchars($row['image_url']).'" class="card-img-top" style="max-height:200px;object-fit:contain;" alt="Pub">';
            }
            echo '<div class="card-body text-center">';
            echo '<h5 class="card-title">'.htmlspecialchars($row['titre']).'</h5>';
            echo '<p class="card-text">'.htmlspecialchars($row['description']).'</p>';
            echo '</div></div></div>';
        }
        echo '</div>';

        // Pagination
        if ($total_pages > 1) {
            echo '<nav aria-label="Pagination publicités"><ul class="pagination justify-content-center">';
            for($p=1;$p<=$total_pages;$p++){
                $active_class = ($p==$page) ? 'active' : '';
                echo '<li class="page-item '.$active_class.'"><a class="page-link" href="index.php?page='.$p.'">'.$p.'</a></li>';
            }
            echo '</ul></nav>';
        }
    } else {
        echo '<div class="alert alert-info mt-4">Aucune publicité pour le moment.</div>';
    }

} elseif ($section === 'actualites') {
    echo "<h2>Actualités</h2>";
    $res = $conn->query("SELECT * FROM actualites ORDER BY id DESC LIMIT 10");
    if ($res && $res->num_rows > 0) {
        while($row = $res->fetch_assoc()){
            echo "<div class='article'>";
            echo "<h3>".htmlspecialchars($row['titre'])."</h3>";
            echo "<p>".nl2br(htmlspecialchars($row['contenu']))."</p>";
            if(!empty($row['image_url'])) echo "<img src='".htmlspecialchars($row['image_url'])."' alt='Image actualité'>";
            echo "</div><hr>";
        }
    } else {
        echo '<div class="alert alert-info">Aucune actualité publiée pour le moment.</div>';
    }

} elseif ($section === 'evenements') {
    echo "<h2>Événements</h2>";
    $res = $conn->query("SELECT * FROM evenements ORDER BY date_event DESC LIMIT 10");
    if ($res && $res->num_rows > 0) {
        while($row = $res->fetch_assoc()){
            echo "<div class='event'>";
            echo "<h3>".htmlspecialchars($row['titre'])." (".htmlspecialchars($row['date_event']).")</h3>";
            echo "<p>".nl2br(htmlspecialchars($row['description']))."</p>";
            if(!empty($row['image_url'])) echo "<img src='".htmlspecialchars($row['image_url'])."' alt='Image événement'>";
            echo "</div><hr>";
        }
    } else {
        echo '<div class="alert alert-info">Aucun événement pour le moment.</div>';
    }

} elseif ($section === 'galerie') {
    echo "<h2>Galerie</h2>";
    $res = $conn->query("SELECT * FROM galerie ORDER BY id DESC");
    echo "<div class='gallery'>";
    if ($res && $res->num_rows > 0) {
        while($row = $res->fetch_assoc()){
            if(!empty($row['image_url'])){
                echo "<div><img src='".htmlspecialchars($row['image_url'])."' alt='".htmlspecialchars($row['titre'])."'></div>";
            }
        }
    } else {
        echo "<p>Aucune image pour le moment.</p>";
    }
    echo "</div>";

} else {
    // Section inconnue → retour accueil
    header("Location: index.php");
    exit;
}
?>
</div>

<!-- Footer -->
<footer>
  <div class="container">
    <p class="mb-1">© <?php echo date('Y'); ?> Forum de la Jeunesse Libérale — Tous droits réservés.</p>
    <p class="mb-0">
      <a href="contact.php">Contact</a> ·
      <a href="index.php?section=actualites">Actualités</a> ·
      <a href="index.php?section=evenements">Événements</a> ·
      <a href="index.php?section=galerie">Galerie</a>
    </p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
