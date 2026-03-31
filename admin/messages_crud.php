<?php
session_start();
include __DIR__ . '/../includes/config.php';
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php?err=auth"); exit; }

/* Ajout d'un message (si besoin côté admin, mais surtout côté public contact.php) */
if (isset($_POST['add'])) {
    $nom     = $_POST['nom'];
    $email   = $_POST['email'];
    $message = $_POST['message'];
    $file_url = null;
    $image_url = null;

    if (!empty($_FILES['file']['name'])) {
        $filename = time().'_'.basename($_FILES['file']['name']);
        $target   = __DIR__."/../uploads/".$filename;
        if (move_uploaded_file($_FILES['file']['tmp_name'],$target)) {
            $file_url = "uploads/".$filename;
        }
    }

    if (!empty($_FILES['image']['name'])) {
        $filename = time().'_'.basename($_FILES['image']['name']);
        $target   = __DIR__."/../uploads/".$filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'],$target)) {
            $image_url = "uploads/".$filename;
        }
    }

    $stmt=$conn->prepare("INSERT INTO messages (nom,email,message,file_url,image_url) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss",$nom,$email,$message,$file_url,$image_url);
    $stmt->execute();
}

/* Réponse admin */
if (isset($_POST['reply'])) {
    $id = intval($_POST['id']);
    $reponse = $_POST['reponse'];
    $stmt = $conn->prepare("UPDATE messages SET reponse=? WHERE id=?");
    $stmt->bind_param("si", $reponse, $id);
    $stmt->execute();
}

/* Suppression */
if (isset($_GET['delete'])) {
    $id=intval($_GET['delete']);
    $res=$conn->query("SELECT file_url,image_url FROM messages WHERE id=$id");
    $row=$res->fetch_assoc();
    if(!empty($row['file_url'])){ $abs=__DIR__."/../".$row['file_url']; if(is_file($abs)) unlink($abs);}
    if(!empty($row['image_url'])){ $abs=__DIR__."/../".$row['image_url']; if(is_file($abs)) unlink($abs);}
    $conn->query("DELETE FROM messages WHERE id=$id");
}

/* Listing */
$result=$conn->query("SELECT * FROM messages ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Messages</title>
<style>
body{font-family:Arial,sans-serif;background:#f0f2f5;margin:0;}
.navbar{background:#0b5ed7;padding:15px;color:#fff;text-align:center;}
.container{max-width:1000px;margin:40px auto;background:#fff;padding:30px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #ddd;padding:10px;text-align:center;vertical-align:top;}
th{background:#0b5ed7;color:#fff;}
tr:nth-child(even){background:#f9f9f9;}
textarea{width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;}
button{padding:6px 12px;background:#0b5ed7;color:#fff;border:none;border-radius:6px;cursor:pointer;}
button:hover{background:#084298;}
a.delete-btn{padding:6px 12px;background:#dc3545;color:#fff;border-radius:6px;text-decoration:none;}
a.delete-btn:hover{background:#a71d2a;}
</style>
</head>
<body>
<div class="navbar"><h1>Gestion Messages</h1></div>
<div class="container">
<table>
<tr><th>ID</th><th>Nom</th><th>Email</th><th>Message</th><th>Fichier</th><th>Image</th><th>Réponse Admin</th><th>Actions</th></tr>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['nom']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
<td><?php if($row['file_url']): ?><a href="../<?= $row['file_url'] ?>" target="_blank">Voir fichier</a><?php endif; ?></td>
<td><?php if($row['image_url']): ?><img src="../<?= $row['image_url'] ?>" style="max-width:80px;border-radius:6px;"><?php endif; ?></td>
<td>
  <?php if($row['reponse']): ?>
    <?= nl2br(htmlspecialchars($row['reponse'])) ?>
  <?php else: ?>
    <form method="post">
      <textarea name="reponse" placeholder="Votre réponse..." required></textarea>
      <input type="hidden" name="id" value="<?= $row['id'] ?>">
      <button type="submit" name="reply">Envoyer</button>
    </form>
  <?php endif; ?>
</td>
<td><a href="?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Supprimer ?')">Supprimer</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
