<?php
session_start();
require_once('connect.php');
$meeting_id = $_GET['meeting_id'];
$query = "DELETE FROM meet_record_tb WHERE meeting_id = $meeting_id";
$res = mysqli_query($link, $query);
if ($res) {
    echo "<script>alert('Meeting Deleted Successfully!');window.location.href='usermeetrecord.php';</script>";
} else {
    echo "<script>alert('Meeting Not Deleted!');window.location.href='usermeetrecord.php';</script>";
}
?>
