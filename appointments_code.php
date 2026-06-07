<?php
session_start();
require_once('connect.php');

if (!isset($_SESSION['name'])) {
    header('Location: userlogin.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_SESSION['name']; // Use session name as user_id
    $date = $_POST['date'];
    $time_slot = $_POST['time_slot']; // Get time slot from the dropdown
    $purpose = $_POST['purpose'];
    $meeting_mode = $_POST['meeting_mode'];
    $status = 'Pending';

    // Extract 'from_time' and 'to_time' from the selected time slot
    list($from_time, $to_time) = explode("-", $time_slot);

    // Ensure database connection is established
    if (!$link) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Check if the time slot is already booked with status "Pending" or "Approved"
    $checkQuery = "SELECT COUNT(*) AS count FROM `meet_record_tb` 
                   WHERE `date` = '$date' 
                   AND `from_time` = '$from_time' 
                   AND `to_time` = '$to_time'
                   AND `status` IN ('Pending', 'Approved')";  // Only count active meetings

    $checkResult = mysqli_query($link, $checkQuery);
    $row = mysqli_fetch_assoc($checkResult);
    
    if ($row['count'] > 0) {  // If the slot is taken
        echo "<script>alert('This time slot is already booked. Please choose another slot.'); window.location.href = 'appointments.php';</script>";
        exit();
    }

    // Insert appointment into the database
    $query = "INSERT INTO `meet_record_tb`(`user_id`, `date`, `from_time`, `to_time`, `purpose`, `meeting_mode`, `status`) 
              VALUES ('$name', '$date', '$from_time', '$to_time', '$purpose', '$meeting_mode', '$status')";

    if (mysqli_query($link, $query)) {
        echo "<script>alert('Appointment booked successfully!'); window.location.href = 'booking_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error booking appointment: " . mysqli_error($link) . "');</script>";
    }
}
?>
