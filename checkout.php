<?php 
include "connection.php";
if(empty($_SESSION["user_id"]))
{
	header('location:login.php');
}
?>