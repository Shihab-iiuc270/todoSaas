<?php
session_start();
include("./config/db.php");
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_task'])){
    $title = trim($_POST['title']);
    $userId = $_SESSION['user_id'];

    if(!empty($title)){
        $stmt = $conn->prepare(
            "insert into tasks (user_id,title) values (?,?)"
        );
        $stmt->execute([
            $userId,$title
        ]);
    }
    header("Location: dashboard.php");
    exit();
}
?>