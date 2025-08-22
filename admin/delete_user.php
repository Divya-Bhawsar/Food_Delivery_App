<?php
include('config/cont.php');

error_reporting(0);
session_start();

mysqli_query($con,"DELETE FROM `users` WHERE u_id = '".$_GET['user_del']."'");
header("location:all_users.php");  

?>