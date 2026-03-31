<?php
session_start();
include __DIR__ . '/../includes/config.php';
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php?err=auth"); exit; }

/* Ajout */
if (isset($_POST['add'])) {
    $titre = $_POST['titre'];
    $contenu = $_POST['contenu'];
    $image_url = null;

    if (!empty($_FILES['image']['name'])) {
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $target   = __DIR__ . "/../uploads/" . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image_url = "uploads/" . $filename;
        }
    }

    $stmt = $conn->prepare("INSERT INTO histoire (titre, contenu, image_url) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $titre, $contenu, $image_url);
    $stmt->execute();
}

/* Suppression */
if (isset($_GET['delete'])) {
    $id  = intval($_GET['delete']);
    $res = $conn->query("SELECT image_url FROM histoire WHERE id=$id");
    $row = $res->fetch_assoc();
    if (!empty($row['image_url'])) {
        $abs = __DIR__ . "/../" . $row['image_url'];
        if (is_file($abs)) unlink($abs);
    }
    $conn->query("DELETE FROM histoire WHERE id=$id");
}

/* Listing */
$result = $conn->query("SELECT * FROM histoire ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Histoire</title>
<style>
/* Design moderne, logique inchangée */
body{font-family:Arial,sans-serif;background:#f0f2f5;margin:0;}
.navbar{background:#0b5ed7;padding:15px;color:#fff;display:flex;justify-content:center;align-items:center;}
.container{max-width:1000px;margin:40px auto;background:#fff;padding:30px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
form{margin-bottom:20px;}
form input,form textarea,form button{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px;}
form textarea{min-height:140px;resize:vertical;}
form button{background:#0b5ed7;color:#fff;border:none;cursor:pointer;transition:.3s;}
form button:hover{background:#084298;}
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;margin-top:10px;}
th,td{border:1px solid #ddd;padding:10px;text-align:center;vertical-align:top;}
th{background:#0b5ed7;color:#fff;}
tr:nth-child(even){background:#f9f9f9;}
img{max-width:100px;border-radius:6px;box-shadow:0 2px 6px rgba(0,0,0,0.08);}
.actions{display:flex;gap:8px;justify-content:center;}
a.delete-btn{padding:6px 12px;background:#dc3545;color:#fff;border-radius:6px;text-decoration:none;}
a.delete-btn:hover{background:#a71d2a;}
.top-actions{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;}
.top-actions a{color:#0b5ed7;text-decoration:none;font-weight:bold;}
.top-actions a:hover{text-decoration:underline;}
</style>
</head>
<body>
<div class="navbar"><h1>Gestion Histoire</h1></div>

<div class="container">
  <div class="top-actions">
    <span></span>
    <a href="dashboard.php">← Retour au dashboard</a>
  </div>

  <form method="post" enctype="multipart/form-data">
    <input type="text" name="titre" placeholder="Titre" required>
    <textarea name="contenu" placeholder="Contenu" required></textarea>
    <input type="file" name="image" accept="image/*">
    <button type="submit" name="add">Ajouter</button>
  </form>

  <div class="table-wrap">
    <table>
      <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Contenu</th>
        <th>Image</th>
        <th>Actions</th>
      </tr>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['titre']) ?></td>
        <td><?= nl2br(htmlspecialchars($row['contenu'])) ?></td>
        <td>
          <?php if(!empty($row['image_url'])): ?>
            <img src="../<?= $row['image_url'] ?>" alt="image">
          <?php endif; ?>
        </td>
        <td class="actions">
          <a href="?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Supprimer cette entrée ?')">Supprimer</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>
