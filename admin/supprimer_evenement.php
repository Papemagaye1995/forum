<?php
include '../includes/db.php';
include '../includes/functions.php';
require_admin();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT image FROM evenements WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $row = $res->fetch_assoc()) {
        if ($row['image'] && file_exists("../assets/images/".$row['image'])) {
            unlink("../assets/images/".$row['image']);
        }
    }
    $stmtDel = $conn->prepare("DELETE FROM evenements WHERE id=?");
    $stmtDel->bind_param("i", $id);
    $stmtDel->execute();
}
header("Location: evenements_crud.php");
exit;
