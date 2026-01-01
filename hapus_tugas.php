<?php 
$conn = new mysqli("localhost", "root", "", "to_do_list_v2");
if ($conn -> connect_error){
    die ("Koneksi gagal : " . $conn -> connect_error);
}

if(isset($_POST['delete-task'])){

     $task_id = $_POST['task_id'];

     $sql = "DELETE FROM tasks WHERE id =?";
     $stmt = $conn -> prepare($sql);
     $stmt -> bind_param("i", $task_id);

     if($stmt -> execute()){
        header("Location: home.php?status=deleted");
        exit;
     }
     else{
        echo "Gagal menghapus taks";
     }
}
?>