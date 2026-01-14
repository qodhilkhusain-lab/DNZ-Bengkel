<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_bengkel";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Error: " . mysqli_connect_error());
}
?>