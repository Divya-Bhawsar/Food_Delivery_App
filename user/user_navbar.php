<?php 
session_start();
?>
<DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Important to make website responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online food Delivery Website</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <!-- Link our CSS file --->
    <link rel="stylesheet" href="style.css">
<style>
nav
{
    padding:1.5%;
    font-size:large;
    color:white;
}
</style>
 </head>
<body>
<nav class="navbar navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
    <a class="navbar-brand" href="#"> <img class="img-rounded" src="../images/logo.png" alt="" width="70%"> </a>
    <a class="navbar-brand" href="#" style="font-weight:bold; margin-left:-160px; color:red;font-family:  sans-serif; ">
    <span class="glyphicon glyphicon-fire">WowFood</span></a>
    </div>
                <ul class="nav navbar-nav navbar-right">
                    <li>
                        <a href="home.php">Home</a>
                    </li>
                    <li>
                        <a href="category.php">Restaurant</a>
                    </li>
                    <li>
                        <a href="profile.php">My Account</a>
                    </li>
                    <li>
                        <a href="logout.php">Logout</a>
                    </li>
                </ul>
         </div>
</nav>
</body>
</html>
