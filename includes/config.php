<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "forum_de_la_jeunesse_libérale";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
?>
