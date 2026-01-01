<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$page = 'today';
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Today</title>
    <link rel="stylesheet" href="CSS/home.css">
</head>
<body>

<?php include 'partials/sidebar.php'; ?>

<div class="content">
    <h1>Today</h1>

    <div class="task-list">
        <div class="task-content">
            <img src="IMG/today.img" alt=""><br>
            <p>
                <b>Have a marvelous day off, <?= htmlspecialchars($_SESSION['username']); ?></b><br>
                Schedule days off in the Productivity tab <br>
                of your Settings menu. <br>
            </p>
            <div class="add-task-inline">
                <button>+ Add task</button>
            </div>
        </div>
    </div>
</div>
<?php include 'partials/popup_add_task.php'; ?>
<script src="js/home.js"></script>
</body>
</html>
