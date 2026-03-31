<?php
// hash.php
// Script simple pour générer un mot de passe hashé

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = trim($_POST['password'] ?? '');
    if ($password) {
        // Génération du hash avec l’algorithme par défaut (bcrypt)
        $hash = password_hash($password, PASSWORD_DEFAULT);
        echo "<h3>Mot de passe : " . htmlspecialchars($password) . "</h3>";
        echo "<h3>Hash généré :</h3>";
        echo "<textarea rows='4' cols='80'>" . htmlspecialchars($hash) . "</textarea>";
    } else {
        echo "<p style='color:red'>Veuillez entrer un mot de passe.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Générateur de hash PHP</title>
<style>
body { font-family: Arial, sans-serif; background:#f6f8fb; padding:20px; }
form { margin-bottom:20px; }
input[type=text] { padding:10px; width:300px; border:1px solid #ccc; border-radius:6px; }
button { padding:10px 20px; background:#0b5ed7; color:#fff; border:none; border-radius:6px; cursor:pointer; }
button:hover { background:#084298; }
textarea { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; }
</style>
</head>
<body>
<h2>Générateur de hash (password_hash)</h2>
<form method="post">
    <label>Entrez le mot de passe :</label><br>
    <input type="text" name="password" required>
    <button type="submit">Générer le hash</button>
</form>
</body>
</html>
