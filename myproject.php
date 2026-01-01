<?php 
session_start();
$page = 'myproject';

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$conn = new mysqli("localhost", "root", "", "to_do_list_v2");

$projects = $conn -> query("SELECT * FROM tasks WHERE user_id=$user_id AND status='inbox' ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Projects</title>
    <link rel="stylesheet" href="CSS/home.css">
</head>
<body>
    <?php include 'partials/sidebar.php'; ?>

    <div class="content">
        <h1>My Projects</h1>

        <?php if ($projects->num_rows > 0): ?>
            <?php while ($row = $projects->fetch_assoc()): ?>
                <div class="task-card">
                    <p class="task-text"><?= htmlspecialchars($row['task_text']); ?></p>
                    <small class="task-deadline">Deadline: <?= $row['deadline']; ?></small>

                    <form action="selesai_tugas.php" method="POST">
                        <input type="hidden" name="task_id" value="<?= $row['id']; ?>">
                        <button class="finish-btn">Mark as Done</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No projects added yet.</p>
        <?php endif; ?>
    </div>

</body>
</html>