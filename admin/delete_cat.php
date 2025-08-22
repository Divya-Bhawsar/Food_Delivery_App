<?php
include("config/cont.php");
error_reporting(0);
session_start();

mysqli_query($con,"DELETE FROM `res_category` WHERE c_id = '".$_GET['cat_del']."'");
header("location:add_cat.php");  

?>
          