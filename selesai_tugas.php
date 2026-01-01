<?php
session_start();
$conn = new mysqli("localhost", "root", "", "to_do_list_v2");

$user_id = $_SESSION['user_id'];
$task_id = $_POST['task_id'];

$sql = "UPDATE tasks SET status='completed' WHERE id=? AND user_id=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $task_id, $user_id);
$stmt->execute();

header("Location: myproject.php");
exit();

?>
