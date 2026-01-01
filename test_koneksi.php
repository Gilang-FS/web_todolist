<?php
$conn = mysqli_connect("localhost", "root", "", "to_do_list_v2");

if (!$conn) {
    die("GAGAL: " . mysqli_connect_error());
}

echo "KONEKSI BERHASIL";
