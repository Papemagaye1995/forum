<?php
session_start();
include __DIR__ . '/../includes/config.php';
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php?err=auth"); exit; }

/* Ajout */
if (isset($_POST['add'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $image_url = null;

    if (!empty($_FILES['image']['name'])) {
        $filename = time().'_'.basename($_FILES['image']['name']);
        $target   = __DIR__."/../uploads/".$filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'],$target)) {
            $image_url = "uploads/".$filename;
        }
    }

    $stmt=$conn->prepare("INSERT INTO publicites (titre,description,image_url) VALUES (?,?,?)");
    $stmt->bind_param("sss",$titre,$description,$image_url);
    $stmt->execute();
}

/* Modification */
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $titre = $_POST['titre'];
    $description = $_POST['description'];

    $stmt=$conn->prepare("UPDATE publicites SET titre=?, description=? WHERE id=?");
    $stmt->bind_param("ssi",$titre,$description,$id);
    $stmt->execute();
}

/* Suppression */
if (isset($_GET['delete'])) {
    $id=intval($_GET['delete']);
    $res=$conn->query("SELECT image_url FROM publicites WHERE id=$id");
    $row=$res->fetch_assoc();
    if(!empty($row['image_url'])){ $abs=__DIR__."/../".$row['image_url']; if(is_file($abs)) unlink($abs);}
    $conn->query("DELETE FROM publicites WHERE id=$id");
}

/* Listing */
$result=$conn->query("SELECT * FROM publicites ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Publicités</title>
<style>
body{font-family:Arial,sans-serif;background:#f0f2f5;margin:0;}
.navbar{background:#0b5ed7;padding:15px;color:#fff;text-align:center;}
.container{max-width:1000px;margin:40px auto;background:#fff;padding:30px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #ddd;padding:10px;text-align:center;vertical-align:top;}
th{background:#0b5ed7;color:#fff;}
tr:nth-child(even){background:#f9f9f9;}
input,textarea{width:100%;padding:8px;margin:5px 0;border:1px solid #ccc;border-radius:6px;}
button{padding:6px 12px;background:#0b5ed7;color:#fff;border:none;border-radius:6px;cursor:pointer;}
button:hover{background:#084298;}
a.delete-btn{padding:6px 12px;background:#dc3545;color:#fff;border-radius:6px;text-decoration:none;}
a.delete-btn:hover{background:#a71d2a;}
img{max-width:120px;border-radius:6px;}
</style>
</head>
<body>
<div class="navbar"><h1>Gestion Publicités</h1></div>
<div class="container">

<!-- Formulaire ajout -->
<h2>Ajouter une publicité</h2>
<form method="post" enctype="multipart/form-data">
  <input type="text" name="titre" placeholder="Titre" required>
  <textarea name="description" placeholder="Description"></textarea>
  <input type="file" name="image" accept="image/*" required>
  <button type="submit" name="add">Publier</button>
</form>

<!-- Liste -->
<h2>Liste des publicités</h2>
<table>
<tr><th>ID</th><th>Titre</th><th>Description</th><th>Image</th><th>Actions</th></tr>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['titre']) ?></td>
<td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
<td><?php if($row['image_url']): ?><img src="../<?= $row['image_url'] ?>"><?php endif; ?></td>
<td>
  <!-- Formulaire édition -->
  <form method="post" style="margin-bottom:10px;">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <input type="text" name="titre" value="<?= htmlspecialchars($row['titre']) ?>" required>
    <textarea name="description"><?= htmlspecialchars($row['description']) ?></textarea>
    <button type="submit" name="edit">Modifier</button>
  </form>
  <a href="?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Supprimer ?')">Supprimer</a>
</td>
</tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>
