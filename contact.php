<?php
// Connexion à la base via includes/config.php
include __DIR__ . '/includes/config.php';

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom']);
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);
    $file_url = null;
    $image_url = null;

    // Upload fichier
    if (!empty($_FILES['file']['name'])) {
        $filename = time().'_'.basename($_FILES['file']['name']);
        $target   = __DIR__."/uploads/".$filename;
        if (move_uploaded_file($_FILES['file']['tmp_name'],$target)) {
            $file_url = "uploads/".$filename;
        }
    }

    // Upload image
    if (!empty($_FILES['image']['name'])) {
        $filename = time().'_'.basename($_FILES['image']['name']);
        $target   = __DIR__."/uploads/".$filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'],$target)) {
            $image_url = "uploads/".$filename;
        }
    }

    // Insertion en base
    $stmt = $conn->prepare("INSERT INTO messages (nom,email,message,file_url,image_url) VALUES (?,?,?,?,?)");
    if ($stmt) {
        $stmt->bind_param("sssss",$nom,$email,$message,$file_url,$image_url);
        if ($stmt->execute()) {
            $success = "Votre message a été envoyé avec succès ✅";
        } else {
            $error = "Erreur lors de l'envoi du message ❌";
        }
    } else {
        $error = "Erreur de préparation SQL";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Contactez-nous</title>
<style>
body{font-family:Arial,sans-serif;background:#f0f2f5;margin:0;}
.navbar{background:#0b5ed7;padding:15px;color:#fff;text-align:center;}
.container{max-width:700px;margin:40px auto;background:#fff;padding:30px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
form input,form textarea,form button{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px;}
form textarea{min-height:120px;resize:vertical;}
form button{background:#0b5ed7;color:#fff;border:none;cursor:pointer;transition:.3s;}
form button:hover{background:#084298;}
.success{background:#d1e7dd;color:#0f5132;padding:10px;border-radius:6px;margin-bottom:10px;}
.error{background:#f8d7da;color:#842029;padding:10px;border-radius:6px;margin-bottom:10px;}
</style>
</head>
<body>
<div class="navbar"><h1>Contactez-nous</h1></div>
<div class="container">
  <?php if($success): ?><div class="success"><?= $success ?></div><?php endif; ?>
  <?php if($error): ?><div class="error"><?= $error ?></div><?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <input type="text" name="nom" placeholder="Votre nom" required>
    <input type="email" name="email" placeholder="Votre email" required>
    <textarea name="message" placeholder="Votre message" required></textarea>
    <label>Fichier joint :</label>
    <input type="file" name="file">
    <label>Image :</label>
    <input type="file" name="image" accept="image/*">
    <button type="submit">Envoyer</button>
  </form>
</div>
</body>
</html>
