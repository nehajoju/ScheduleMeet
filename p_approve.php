<?php
SESSION_START();
require_once('connect.php');

if (isset($_SESSION['username']) && isset($_GET['meeting_id'])) {
      $meeting_id = $_GET['meeting_id'];

      // Query to approve booking
      $query = "UPDATE meet_record_tb SET status='Approved' WHERE meeting_id ='$meeting_id'";
      if (mysqli_query($link, $query)) {
            // Fetch user ID associated with the booking
            $user_query = "SELECT user_id FROM meet_record_tb WHERE meeting_id ='$meeting_id'";
            $user_result = mysqli_query($link, $user_query);
            $user = mysqli_fetch_assoc($user_result);
            $user_id = $user['user_id'];

            // Insert notification for the user
            $message = "Your booking with ID $meeting_id has been approved.";
            $notif_query = "INSERT INTO notifications (user_id, message, status) VALUES ('$user_id', '$message', 'unread')";
            mysqli_query($link, $notif_query);

            echo "<script>alert('Booking approved successfully!'); window.location.href = 'principal_schedule_meeting.php';</script>";
      } else {
            echo "<script>alert('Error approving booking.'); window.location.href = 'principal_schedule_meeting.php';</script>";
      }
} else {
      header('Location: principal_login.html');
}
