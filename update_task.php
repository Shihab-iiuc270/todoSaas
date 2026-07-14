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
    "SELECT * FROM tasks
     WHERE id = ?
     AND user_id = ?"
);

$stmt->execute([
    $id,
    $userId
]);

$task = $stmt->fetch(PDO::FETCH_ASSOC);


if ($task) {

    if ($task['status'] === 'pending') {

        $newStatus = 'completed';

    } else {

        $newStatus = 'pending';

    }


    $stmt = $conn->prepare(
        "UPDATE tasks
         SET status = ?
         WHERE id = ?
         AND user_id = ?"
    );

    $stmt->execute([
        $newStatus,
        $id,
        $userId
    ]);

}


header("Location: dashboard.php");

exit;