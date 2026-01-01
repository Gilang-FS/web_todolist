<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "to_do_list_v2";

$conn = mysqli_connect($host, $user, $pass, $db, 3306);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
