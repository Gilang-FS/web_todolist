<?php
session_start();
require_once "koneksi.php";


if (isset($_POST['masuk'])) {
    $login_id = $_POST['login_id'];
    $password = $_POST['password'];

    // Cek user dari database
    $sql = "SELECT * FROM data_user WHERE (username = '$login_id' OR email_user = '$login_id') AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Simpan username ke session
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['email'] = $row['email'];

        // Arahkan ke halaman utama
        header("Location: home.php");
        exit();
    } else {
        echo "<script>alert('Username atau password salah!'); window.location='index.php';</script>";
    }
}
?>
