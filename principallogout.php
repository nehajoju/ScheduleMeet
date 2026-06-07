<?php
SESSION_START();

if(SESSION_DESTROY()){
	header('location:principal_login.html');
}