<?php
session_start();
require_once('connect.php');

if (!isset($_GET['user_id'])) {
    echo "<script>alert('User ID is missing!');window.location.href = 'admin_userdetails.php';</script>";
    exit();
}

$user_id = $_GET['user_id'];

// Delete user from user_tb
$query = "DELETE FROM `user_tb` WHERE `user_id` = '$user_id'";
mysqli_query($link, $query);

// Check if any meetings exist for the deleted user
$meetingQuery = "SELECT * FROM `meet_record_tb` WHERE `user_id` = '$user_id'";
$meetingResult = mysqli_query($link, $meetingQuery);
$hasMeetings = mysqli_num_rows($meetingResult) > 0;

if ($hasMeetings) {
    echo "<script>
        if (confirm('User deleted! Do you want to delete all their meetings?')) {
            window.location.href = 'delete_meetings.php?user_id=$user_id';
        } else {
            window.location.href = 'admin_userdetails.php';
        }
    </script>";
} else {
    echo "<script>alert('User deleted successfully!'); window.location.href = 'admin_userdetails.php';</script>";
}
?>
