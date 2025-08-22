<?php
session_start();
define('SITEURL','http://localhost/Food%20Delivery%20App/');
$servername="localhost";
$username="root";
$password="";
$database="Food_Delivery";
$con=mysqli_connect($servername,$username,$password,$database);  
if(!$con)
{
    die("connection failed" . mysqli_error($con));
}
//echo "Connected succesfully";
?>