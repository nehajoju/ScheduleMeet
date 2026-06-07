<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['name'])) {
    header('Location: userlogin.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $meeting_id = $_POST['meeting_id'];
    $new_date = $_POST['date'];
    $time_slot = $_POST['time_slot'];
    $purpose = $_POST['purpose'];
    $new_mode = $_POST['meeting_mode'];
    $user_name = $_SESSION['name']; // Using 'name' instead of 'user_id'

    // Extract start and end time from the selected slot
    list($new_from_time, $new_to_time) = explode('-', $time_slot);

    // Check if the new time slot is already booked
    $check_query = "SELECT COUNT(*) AS count FROM meet_record_tb 
                    WHERE date = ? 
                    AND meeting_id != ? 
                    AND from_time = ? 
                    AND to_time = ?
                    AND status IN ('Pending', 'Approved')";

    $stmt_check = mysqli_prepare($link, $check_query);
    mysqli_stmt_bind_param($stmt_check, "siss", $new_date, $meeting_id, $new_from_time, $new_to_time);
    mysqli_stmt_execute($stmt_check);
    $result_check = mysqli_stmt_get_result($stmt_check);
    $row = mysqli_fetch_assoc($result_check);

    if ($row['count'] > 0) {
        echo "<script>alert('Selected time slot is already booked. Please choose a different slot.'); window.location.href='reschedule_meeting.php?meeting_id=$meeting_id';</script>";
        exit();
    }

    // Update meeting details and set status to 'Pending'
    $update_query = "UPDATE meet_record_tb 
                     SET date = ?, 
                         from_time = ?, 
                         to_time = ?, 
                         purpose = ?, 
                         meeting_mode = ?,
                         status = 'Pending' 
                     WHERE meeting_id = ?";

    $stmt_update = mysqli_prepare($link, $update_query);
    mysqli_stmt_bind_param($stmt_update, "sssssi", $new_date, $new_from_time, $new_to_time, $purpose, $new_mode, $meeting_id);
    
    if (mysqli_stmt_execute($stmt_update)) {
        // Insert notification for admin
        $notification_msg = "Meeting ID $meeting_id has been rescheduled by User: $user_name.";
        $notification_query = "INSERT INTO re_notifications (meeting_id, user_name, message, status, created_at) 
                               VALUES (?, ?, ?, 'Unread', NOW())";
        $stmt_notif = mysqli_prepare($link, $notification_query);
        mysqli_stmt_bind_param($stmt_notif, "iss", $meeting_id, $user_name, $notification_msg);
        mysqli_stmt_execute($stmt_notif);

        echo "<script>alert('Meeting rescheduled successfully! It is now pending admin approval.'); window.location.href='usermeetrecord.php';</script>";
    } else {
        echo "<script>alert('Rescheduling failed. Please try again.'); window.location.href='reschedule_meeting.php?meeting_id=$meeting_id';</script>";
    }

    exit();
}
?>
