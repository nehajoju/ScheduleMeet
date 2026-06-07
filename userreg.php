<?php
session_start();
require_once('connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = trim($_POST['fname']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = trim($_POST['email']);
    $category = $_POST['category'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!'); window.location.href = 'userreg.html';</script>";
        exit();
    }

    // Check if user already exists
    $stmt = mysqli_prepare($link, "SELECT * FROM user_tb WHERE phone_no = ? OR email = ? OR name = ?");
    mysqli_stmt_bind_param($stmt, "sss", $phone, $email, $fname);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('User  already exists!'); window.location.href = 'userlogin.html';</script>";
        exit();
    }
    mysqli_stmt_close($stmt);

    // Insert new user securely
    $stmt = mysqli_prepare($link, "INSERT INTO user_tb (name, phone_no, password, email, category) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $fname, $phone, $password, $email, $category);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Registration successful!'); window.location.href = 'userlogin.html';</script>";
    } else {
        echo "<script>alert('Error in registration: " . mysqli_error($link) . "'); window.location.href = 'userreg.html';</script>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($link);
}
