<?php
session_start();
require_once('connect.php');
$fname = $_POST['fname'];
$password = $_POST['password'];
$result = mysqli_query($link, "SELECT * FROM `user_tb` WHERE `name`='$fname' and password = '$password'");
$check = mysqli_fetch_array($result);
if(isset($check)){
	$_SESSION['name'] = $_POST['fname'];
	header('location:booking_dashboard.php');
}
else
{
   echo "<script type='text/javascript' rel='javascript'>alert('USERNAME OR PASSWORD IS INCORRECT!!!');window.location.href = 'userlogin.html';</script>";   
}
?>