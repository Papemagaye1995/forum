<?php
if (!isset($page_title)) $page_title = 'Forum de la Jeunesse Libérale';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title) ?></title>
<style>
:root{
  --primary:#0b5ed7; 
  --secondary:#ffc107; 
  --dark:#0b1220; 
  --light:#f6f8fb;
}

/* Reset & base */
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Segoe UI,Roboto,Ubuntu,Arial,sans-serif;background:var(--light);color:#222;line-height:1.6}
a{text-decoration:none}

/* Container */
.container{max-width:1100px;margin:0 auto;padding:16px}

/* Navigation */
.nav{background:linear-gradient(90deg,#0b5ed7,#084298);position:sticky;top:0;z-index:10}
.nav .wrap{display:flex;align-items:center;justify-content:space-between;padding:10px 16px}
.brand{display:flex;align-items:center;gap:10px;font-weight:700;color:#fff}
.brand img{width:60px;height:60px;border-radius:50%;transition:transform .3s}
.brand img:hover{transform:scale(1.1) rotate(-5deg)}
.menu{display:flex;gap:14px;flex-wrap:wrap}
.menu a{font-weight:600}

/* Boutons */
.btn{display:inline-block;padding:12px 20px;border-radius:30px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;transition:all 0.3s ease;cursor:pointer;border:none}
.btn-primary{background:linear-gradient(135deg,#0b5ed7,#084298);color:#ffc107;box-shadow:0 4px 10px rgba(11,94,215,.3)}
.btn-primary:hover{background:linear-gradient(135deg,#084298,#0b5ed7);transform:translateY(-2px);color:#fff}
.btn-outline{background:#fff;color:#084298;border:2px solid #0b5ed7}
.btn-outline:hover{background:#0b5ed7;color:#ffc107;transform:scale(1.05)}
.btn-warning{background:linear-gradient(135deg,#ffc107,#ff9800);color:#111;box-shadow:0 4px 10px rgba(255,193,7,.3)}
.btn-warning:hover{background:linear-gradient(135deg,#ff9800,#ffc107);transform:translateY(-2px);color:#fff}

/* Cartes */
.card{background:#fff;border-radius:16px;padding:20px;margin:20px 0;box-shadow:0 4px 12px rgba(0,0,0,.1)}
.card h2{margin:0 0 10px}

/* Inputs */
.input,textarea{width:100%;padding:10px;border:1px solid #ccd3e0;border-radius:8px;margin:6px 0;background:#fff}

/* Images publiques */
.public-img{max-width:250px;height:auto;border-radius:12px;display:block;margin:0 auto}

/* Grille galerie */
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px}

/* Footer */
.footer{background:#fff;border-top:1px solid #e6e6e6;margin-top:24px}
.footer .wrap{padding:16px;color:#555;display:flex;justify-content:space-between;flex-wrap:wrap}

/* Miniatures côté admin */
.admin-img {
  max-width: 80px;   /* largeur réduite */
  height: auto;
  border-radius: 6px;
}
</style>
</head>
<body>
<nav class="nav">
  <div class="wrap">
    <a class="brand" href="/forum_de_la_jeunesse_libérale/index.php">
      <img src="forum_de_la_jeunesse_libérale/assets/images/logo.jpg" alt="Logo">
      <span>forum_de_la_jeunesse_libérale</span>
    </a>
    <div class="menu">
      <a class="btn btn-outline" href="/forum_de_la_jeunesse_libérale/actualites.php">Actualités</a>
      <a class="btn btn-outline" href="/forum_de_la_jeunesse_libérale/evenement.php">Événements</a>
      <a class="btn btn-outline" href="/forum_de_la_jeunesse_libérale/galerie.php">Galerie</a>
      <a class="btn btn-outline" href="/forum_de_la_jeunesse_libérale/histoire.php">Histoire</a>
      <a class="btn btn-outline" href="/forum_de_la_jeunesse_libérale/contact.php">Contact</a>
      </div>
  </div>
</nav>
<div class="container">
