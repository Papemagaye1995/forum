<?php
include '../includes/db.php';
include '../includes/functions.php';
require_admin();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmtDel = $conn->prepare("DELETE FROM histoire WHERE id=?");
    $stmtDel->bind_param("i", $id);
    $stmtDel->execute();
}
header("Location: histoire_crud.php");
exit;
