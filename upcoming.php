<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

$sql = "
SELECT * FROM tasks
WHERE user_id = ?
AND status != 'completed'
AND deadline > ?
ORDER BY deadline ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$tasks = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upcoming</title>
    <link rel="stylesheet" href="CSS/home.css">
</head>
<body>

<?php include 'partials/sidebar.php'; ?>
<?php include 'partials/popup_add_task.php'; ?>

<div class="content">
    <h1>Upcoming</h1>

    <?php if ($tasks->num_rows > 0): ?>
        <?php while ($row = $tasks->fetch_assoc()): ?>
            <div class="task-card">
                <p><?= htmlspecialchars($row['task_text']) ?></p>
                <small><?= date('d M Y', strtotime($row['deadline'])) ?></small>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Tidak ada task upcoming 🎉</p>
    <?php endif; ?>
</div>

<script src="js/home.js"></script>
</body>
</html>
