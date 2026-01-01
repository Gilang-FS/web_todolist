<?php
require_once "koneksi.php";

if (isset($_POST['daftar'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        echo "<script>alert('Data tidak boleh kosong!');</script>";
    } else {
        $sql = "INSERT INTO data_user (username, email_user, password) 
                VALUES ('$username', '$email', '$password')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Registrasi berhasil!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Registrasi gagal: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>
