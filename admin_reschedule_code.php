<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['username'])) {
    header('Location: adminlogin.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $meeting_id = $_POST['meeting_id'];
    $new_date = $_POST['date'];
    $time_slot = $_POST['time_slot'];
    $purpose = $_POST['purpose'];
    $new_mode = $_POST['meeting_mode'];

    list($new_from_time, $new_to_time) = explode('-', $time_slot);

    // Check if time slot is already booked
    $check_query = "SELECT 1 FROM meet_record_tb 
                    WHERE date = '$new_date' 
                    AND meeting_id != '$meeting_id' 
                    AND ('$new_from_time' BETWEEN from_time AND to_time 
                         OR '$new_to_time' BETWEEN from_time AND to_time)";
    
    if (mysqli_num_rows(mysqli_query($link, $check_query)) > 0) {
        echo "<script>alert('Time slot already booked. Choose another.'); 
              window.location.href='admin_reschedule_meeting.php?meeting_id=$meeting_id';</script>";
        exit();
    }

    // Get the user_id of the meeting
    $user_query = "SELECT user_id FROM meet_record_tb WHERE meeting_id = '$meeting_id'";
    $user_result = mysqli_query($link, $user_query);
    $user_row = mysqli_fetch_assoc($user_result);
    $user_id = $user_row['user_id'];

    // Update meeting details and set status to 'Approved'
    $update_query = "UPDATE meet_record_tb 
                     SET date='$new_date', from_time='$new_from_time', 
                         to_time='$new_to_time', purpose='$purpose', 
                         meeting_mode='$new_mode', status='Approved' 
                     WHERE meeting_id='$meeting_id'";

    if (mysqli_query($link, $update_query)) {
        // Insert a notification for the user
        $notif_msg = "Your meeting on $new_date at $new_from_time - $new_to_time has been rescheduled.";
        $notif_query = "INSERT INTO notifications (user_id, message, status, created_at) 
                        VALUES ('$user_id', '$notif_msg', 'unread', NOW())";
        mysqli_query($link, $notif_query);

        echo "<script>alert('Meeting rescheduled successfully!'); 
              window.location.href='admin_schedule_meeting.php';</script>";
    } else {
        echo "<script>alert('Rescheduling failed.'); 
              window.location.href='admin_schedule_meeting.php';</script>";
    }
}

?>
