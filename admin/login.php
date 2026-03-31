<?php
session_start();
include __DIR__ . '/../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $admin = $res->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion Admin</title>
  <style>
    body {font-family: Arial, sans-serif; background:#f0f2f5;}
    .login-container {
      max-width:400px; margin:80px auto; padding:20px; background:#fff;
      border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); text-align:center;
    }
    .login-container h2 {color:#0b5ed7; margin-bottom:20px;}
    .input {width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:6px;}
    .btn {width:100%; padding:10px; background:#0b5ed7; color:#fff; border:none; border-radius:6px; cursor:pointer;}
    .btn:hover {background:#084298;}
    .error {color:red; margin-bottom:10px;}
    .home-btn {
      display:inline-block; margin-top:15px; padding:10px 20px;
      background:#198754; color:#fff; border-radius:6px; text-decoration:none;
      transition:0.3s;
    }
    .home-btn:hover {background:#145c32;}
  </style>
</head>
<body>
<div class="login-container">
  <h2>Connexion Admin</h2>
  <?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="post" action="">
    <label>Nom d'utilisateur</label>
    <input type="text" name="username" class="input" required>
    <label>Mot de passe</label>
    <input type="password" name="password" class="input" required>
    <button type="submit" class="btn">Se connecter</button>
  </form>

  <!-- Bouton Accueil -->
  <a href="../index.php" class="home-btn">🏠 Accueil</a>
</div>
</body>
</html>
