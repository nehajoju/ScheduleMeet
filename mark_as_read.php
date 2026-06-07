<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['name'])) {
    header('Location: userlogin.html');
    exit();
}

if (isset($_GET['notification_id'])) {
    $notification_id = intval($_GET['notification_id']);
    $user_id = $_SESSION['name'];

    // Update status to "read"
    $update_query = "UPDATE notifications SET status = 'read' WHERE id = ? AND user_id = ?";
    $stmt_update = mysqli_prepare($link, $update_query);
    mysqli_stmt_bind_param($stmt_update, "is", $notification_id, $user_id);
    mysqli_stmt_execute($stmt_update);

    // Redirect back to notifications page
    header("Location: notifications.php");
    exit();
}
?>
