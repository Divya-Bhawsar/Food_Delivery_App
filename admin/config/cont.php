<?php
if (!defined('SITEURL')) {
    define('SITEURL', 'http://localhost/Food_Delivery_App/'); // Adjust URL as per your setup
}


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