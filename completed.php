<?php
session_start();
$page = 'completed';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$conn = new mysqli("localhost", "root", "", "to_do_list_v2");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$tasks = $conn->query("SELECT * FROM tasks WHERE user_id = $user_id AND status = 'completed' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Completed Tasks</title>
    <link rel="stylesheet" href="CSS/home.css">
</head>
<body>
    <?php include 'partials/sidebar.php'; ?>
<!-- CONTENT -->
<div class="content">
    <h1>Completed Tasks</h1>

    <?php if ($tasks->num_rows > 0): ?>
        <?php while ($row = $tasks->fetch_assoc()): ?>
            <div class="task-box completed">
                <p><?= htmlspecialchars($row['task_text']); ?></p>
                <small>Deadline: <?= $row['deadline']; ?></small>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No completed tasks yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
