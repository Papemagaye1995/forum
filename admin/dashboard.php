<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php?err=auth"); exit; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body{margin:0;font-family:Arial,sans-serif;background:#f0f2f5;}
.sidebar{position:fixed;top:0;left:0;height:100%;width:220px;background:#0b5ed7;color:#fff;padding-top:20px;}
.sidebar a{display:flex;align-items:center;color:#fff;text-decoration:none;padding:12px 20px;font-weight:bold;transition:.3s;}
.sidebar a:hover{background:#084298;}
.sidebar i{margin-right:10px;}
.content{margin-left:220px;padding:30px;}
h1{color:#0b5ed7;}
.card{margin-bottom:20px;}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h3 class="text-center mb-4"><i class="fa-solid fa-user-shield"></i> Admin</h3>
  <a href="actualites_crud.php"><i class="fa-solid fa-newspaper"></i> Actualités</a>
  <a href="evenements_crud.php"><i class="fa-solid fa-calendar-days"></i> Événements</a>
  <a href="galerie_crud.php"><i class="fa-solid fa-image"></i> Galerie</a>
  <a href="messages_crud.php"><i class="fa-solid fa-envelope"></i> Messages</a>
  <a href="publicites_crud.php"><i class="fa-solid fa-bullhorn"></i> Publicités</a>
  <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
</div>

<!-- Contenu principal -->
<div class="content">
  <h1>Bienvenue dans le Tableau de bord du Forum de la Jeunesse Libérale</h1>
  <p>Utilisez le menu à gauche pour gérer vos contenus.</p>

  <div class="row">
    <div class="col-md-4">
      <div class="card p-3 shadow-sm">
        <h5><i class="fa-solid fa-newspaper"></i> Actualités</h5>
        <p>Publiez et gérez les actualités.</p>
        <a href="actualites_crud.php" class="btn btn-primary">Gérer</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 shadow-sm">
        <h5><i class="fa-solid fa-calendar-days"></i> Événements</h5>
        <p>Ajoutez et modifiez vos événements.</p>
        <a href="evenements_crud.php" class="btn btn-primary">Gérer</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 shadow-sm">
        <h5><i class="fa-solid fa-image"></i> Galerie</h5>
        <p>Publiez vos photos dans la galerie.</p>
        <a href="galerie_crud.php" class="btn btn-primary">Gérer</a>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-4">
      <div class="card p-3 shadow-sm">
        <h5><i class="fa-solid fa-envelope"></i> Messages</h5>
        <p>Consultez et répondez aux messages.</p>
        <a href="messages_crud.php" class="btn btn-primary">Gérer</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 shadow-sm">
        <h5><i class="fa-solid fa-bullhorn"></i> Publicités</h5>
        <p>Ajoutez vos annonces pour l’accueil.</p>
        <a href="publicites_crud.php" class="btn btn-primary">Gérer</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
