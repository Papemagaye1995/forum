<?php
include '../includes/db.php';
include '../includes/functions.php';
require_admin();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: messages.php");
exit;
