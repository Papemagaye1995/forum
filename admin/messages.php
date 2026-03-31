<?php
include '../includes/db.php';
include '../includes/functions.php';
require_admin(); // sécurise l'accès

include '../includes/header.php';

// Traitement de la réponse envoyée par l'admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message_id'])) {
    $message_id = intval($_POST['message_id']);
    $reponse = trim($_POST['reponse']);

    if ($reponse) {
        $stmt = $conn->prepare("UPDATE messages SET reponse = ? WHERE id = ?");
        $stmt->bind_param("si", $reponse, $message_id);
        $stmt->execute();
        echo "<div class='alert alert-ok'>Réponse envoyée avec succès.</div>";
    } else {
        echo "<div class='alert alert-err'>La réponse ne peut pas être vide.</div>";
    }
}
?>

<div class="card" style="text-align:center;">
  <h2 style="color:#0b5ed7;">📨 Messages des militants</h2>
  <p>Consultez et répondez aux messages envoyés via la page Contact.</p>
</div>

<div class="card">
  <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;">
    <tr style="background:#0b5ed7;color:#fff;">
      <th>ID</th>
      <th>Message</th>
      <th>Date</th>
      <th>Réponse</th>
      <th>Actions</th>
    </tr>
    <?php
    $res = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
    if ($res && $res->num_rows > 0) {
      while($m = $res->fetch_assoc()){
        echo "<tr>";
        echo "<td>".$m['id']."</td>";
        echo "<td>".htmlspecialchars($m['contenu'])."</td>";
        echo "<td>".$m['created_at']."</td>";
        echo "<td>".($m['reponse'] ? htmlspecialchars($m['reponse']) : "<em>Pas encore de réponse</em>")."</td>";
        echo "<td>
                <form method='post' style='margin:0;'>
                  <input type='hidden' name='message_id' value='".$m['id']."'>
                  <textarea name='reponse' rows='2' class='input' placeholder='Votre réponse...'></textarea>
                  <button type='submit' class='btn btn-primary'>Répondre</button>
                  <a class='btn btn-warning' href='supprimer_message.php?id=".$m['id']."' onclick='return confirm(\"Supprimer ce message ?\")'>Supprimer</a>
                </form>
              </td>";
        echo "</tr>";
      }
    } else {
      echo "<tr><td colspan='5' style='text-align:center;color:#555;'>Aucun message pour le moment.</td></tr>";
    }
    ?>
  </table>
</div>

<?php include '../includes/footer.php'; ?>
