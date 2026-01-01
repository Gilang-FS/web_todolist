<?php
session_start();
$conn = new mysqli("localhost", "root", "", "to_do_list_v2");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (isset($_POST['add-task'])) {

    $user_id = $_SESSION['user_id'];
    $task = $_POST['task-input'];
    $deadline = $_POST['deadline'];

    if (empty($task)) {
        die("Tugas tidak boleh kosong!");
    }

    $sql = "INSERT INTO tasks (user_id, task_text, deadline, status) VALUES (?, ?, ?, 'inbox')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $task, $deadline);

    if ($stmt->execute()) {
        header("Location: home.php?status=success");
        exit();
    } else {
        echo "Gagal menambahkan tugas.";
    }
}
?>
