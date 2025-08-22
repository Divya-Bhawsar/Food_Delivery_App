<?php
include('config/cont.php');
session_start();

?>
<?php
if(!isset($_SESSION['adm_id']))
{
    $_SESSION['mes']="<div style='color: red;'>Please Login to Access Admin panel. </div>";
     header('location:'.SITEURL.'admin/login_admin.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Order Website</title>
    <!--<link rel="stylesheet" href="admin.css">-->
  
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<style>
nav
{
    padding:0.5%;
    font-size:16px;
    color:white;
}
</style>
</head>
<body>

<nav class="navbar navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
    <a class="navbar-brand" href="#"> <img class="img-rounded" src="../images/logo.png" alt="" width="60%"> </a>
    <a class="navbar-brand" href="#" style="font-weight:bold; margin-left:-190px; color:red;font-family:  sans-serif; ">
    <span class="glyphicon glyphicon-fire">WowFood'Manage</span></a>
    </div>
    &nbsp;  &nbsp;  &nbsp;
    <ul class="nav navbar-nav">
      <li><a href="index.php"><span class="glyphicon glyphicon-dashboard"></span> Home</a></li>
      <li><a href="all_users.php"><span class="	glyphicon glyphicon-user"></span>  Users</a></li>
      <li class="dropdown">
        <a class="dropdown-toggle" data-toggle="dropdown" href="#"><span class="glyphicon glyphicon-folder-close"></span> Restaurant
        <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="all_res.php">All Restaurant</a></li>
          <li><a href="add_cat.php">Add Category</a></li>
          <li><a href="add_res.php">Add Restaurant</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <a class="dropdown-toggle" data-toggle="dropdown" href="#"><span class="	glyphicon glyphicon-cutlery"></span> Menu
        <span class="caret"></span></a>
        <ul class="dropdown-menu">
          
          <li><a href="all_menu.php">All Menu</a></li>
          <li><a href="add_menu.php">Add Menu</a></li>
        </ul>
      </li>
      <li><a href="all_order.php"><span class="glyphicon glyphicon-shopping-cart"></span> Orders</a></li>
      
    </ul>
    <ul class="nav navbar-nav navbar-right">
      
      <li><a href="logout.php"><span class="glyphicon glyphicon-log-in"></span> Logout</a></li>
    </ul>
  </div>
</nav>
    <?php

    ?>
    </body>
        </html>