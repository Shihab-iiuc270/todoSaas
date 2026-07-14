<?php

session_start();

require "config/db.php";


if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit;

}


$id = $_GET['id'];

$userId = $_SESSION['user_id'];


$stmt = $conn->prepare(
    "delete FROM tasks
     WHERE id = ?
     AND user_id = ?"
);


$stmt->execute([
    $id,
    $userId
]);


header("Location: dashboard.php");

exit;

?>