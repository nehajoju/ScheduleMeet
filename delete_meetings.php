<?php
session_start();
require_once('connect.php');

if (!isset($_GET['user_id'])) {
    echo "<script>alert('User ID is missing!');window.location.href = 'admin_userdetails.php';</script>";
    exit();
}

$user_id = $_GET['user_id'];

// Delete all meetings associated with this user
$query = "DELETE FROM `meet_record_tb` WHERE `user_id` = '$user_id'";
if (mysqli_query($link, $query)) {
    echo "<script>alert('All meetings for this user have been deleted!'); window.location.href = 'admin_userdetails.php';</script>";
} else {
    echo "<script>alert('Error deleting meetings: " . mysqli_error($link) . "');</script>";
}
?>
