<?php
include("config/cont.php");
error_reporting(0);
session_start();

mysqli_query($con,"DELETE FROM `restaurant` WHERE rs_id = '".$_GET['res_del']."'");
header("location:all_res.php");  

?>
          