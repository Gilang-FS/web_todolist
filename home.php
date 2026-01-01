<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$page = 'inbox';
$username = $_SESSION['username'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inbox</title>
    <link rel="stylesheet" href="CSS/home.css">
</head>
<body>

<?php include 'partials/sidebar.php'; ?>

<div class="content">
    <h1>Inbox</h1>

    <div class="task-list">
        <div class="task-content">
            <img src="IMG/inbox-img2.png" alt=""><br>
            <p>
                Inbox is your go-to spot for quick task <br>
                entry. Clear your mind now, organize <br>
                when you’re ready.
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
