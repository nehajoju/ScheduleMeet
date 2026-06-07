<?php
session_start();
require_once('connect.php');
$uname = $_POST['uname'];
$password = $_POST['password'];
$result = mysqli_query($link, "SELECT * FROM principal_tb WHERE username='$uname' and password = '$password'");
$check = mysqli_fetch_array($result);
if(isset($check)){
	$_SESSION['username'] = $_POST['uname'];
	header('location:principaldashboard.php');
}
else
{
   echo "<script type='text/javascript' rel='javascript'>alert('USERNAME OR PASSWORD IS INCORRECT!!!');window.location.href = 'principal_login.html';</script>";   
}
?>