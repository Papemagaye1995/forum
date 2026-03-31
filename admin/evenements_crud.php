<?php
session_start();
include __DIR__ . '/../includes/config.php';
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: login.php?err=auth"); 
    exit; 
}

/* Ajout */
if (isset($_POST['add'])) {
    $titre       = $_POST['titre'];
    $date_event  = $_POST['date_event'];
    $description = $_POST['description'];
    $image_url   = null;

    if (!empty($_FILES['image']['name'])) {
        $filename = time().'_'.basename($_FILES['image']['name']);
        $target   = __DIR__."/../uploads/".$filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'],$target)) {
            $image_url = "uploads/".$filename;
        }
    }

    $stmt = $conn->prepare("INSERT INTO evenements (titre,date_event,description,image_url) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$titre,$date_event,$description,$image_url);
    $stmt->execute();
}

/* Suppression */
if (isset($_GET['delete'])) {
    $id  = intval($_GET['delete']);
    $res = $conn->query("SELECT image_url FROM evenements WHERE id=$id");
    $row = $res->fetch_assoc();
    if(!empty($row['image_url'])){ 
        $abs = __DIR__."/../".$row['image_url']; 
        if(is_file($abs)) unlink($abs);
    }
    $conn->query("DELETE FROM evenements WHERE id=$id");
}

/* Listing */
$result = $conn->query("SELECT * FROM evenements ORDER BY date_event DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Événements</title>
<style>
body{font-family:Arial,sans-serif;background:#f0f2f5;margin:0;}
.navbar{background:#0b5ed7;padding:15px;color:#fff;text-align:center;}
.container{max-width:1000px;margin:40px auto;background:#fff;padding:30px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
form input,form textarea,form button{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px;}
form textarea{min-height:120px;resize:vertical;}
form button{background:#0b5ed7;color:#fff;border:none;cursor:pointer;transition:.3s;}
form button:hover{background:#084298;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #ddd;padding:10px;text-align:center;}
th{background:#0b5ed7;color:#fff;}
tr:nth-child(even){background:#f9f9f9;}
img.event-thumb{max-width:100px;max-height:80px;border-radius:6px;box-shadow:0 2px 6px rgba(0,0,0,0.08);}
a.delete-btn{padding:6px 12px;background:#dc3545;color:#fff;border-radius:6px;text-decoration:none;}
a.delete-btn:hover{background:#a71d2a;}
</style>
</head>
<body>
<div class="navbar"><h1>Gestion Événements</h1></div>
<div class="container">
<form method="post" enctype="multipart/form-data">
  <input type="text" name="titre" placeholder="Titre" required>
  <input type="date" name="date_event" required>
  <textarea name="description" placeholder="Description" required></textarea>
  <input type="file" name="image" accept="image/*">
  <button type="submit" name="add">Ajouter</button>
</form>

<table>
<tr><th>ID</th><th>Titre</th><th>Date</th><th>Description</th><th>Image</th><th>Actions</th></tr>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['titre']) ?></td>
<td><?= htmlspecialchars($row['date_event']) ?></td>
<td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
<td><?php if($row['image_url']): ?><img src="../<?= $row['image_url'] ?>" class="event-thumb"><?php endif; ?></td>
<td><a href="?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Supprimer ?')">Supprimer</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
