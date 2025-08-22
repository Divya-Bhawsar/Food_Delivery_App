<?php
include('config/cont.php');
session_start();

if(isset($_POST['submit']))
{
	$username = $_POST['username'];
	$password = $_POST['password'];
	 $loginquery ="SELECT * FROM `admin` WHERE username='$username' AND password='$password'";
	$result=mysqli_query($con, $loginquery);
	$row=mysqli_fetch_array($result);
	if(is_array($row))
	{
        $_SESSION['adm_id'] = $row['id'];
        echo $_SESSION['adm_id'];
        header("refresh:0;url=index.php");
	} 
	else
	{
        echo "<script>alert('Invalid Username or Password!');</script>"; 
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="admin.css">
     <!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<style>
.login
{
    width: 400px;
    height: 450px;
    background-color: #f1f2fc;
    border:10px solid   #f1f2fc;
    padding: 2%;
    margin: auto ;
    margin-top:130px;
}
</style>
</head>
<body>

    <div class="login">
        <h1 style="text-align:center; font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif; color:#0e0b6b;">Admin Login Panel</h1>
        <br>
       
        <?php
        if(isset($_SESSION['mes']))
        {
         
             echo $_SESSION['mes'];
             unset($_SESSION['mes']);
             echo "<br>";
            
        }
        ?>
    
        <form class="form-horizontal" action=""  method="post">
        <div class="form-group">
    <label class="control-label col-sm-3" for="email">Username:</label>
    <div class="col-sm-9">
      <input type="text" class="form-control" name="username" placeholder="Enter username">
    </div>
  </div>
  <br>
  <div class="form-group">
    <label class="control-label col-sm-3" for="pwd">Password:</label>
    <div class="col-sm-9">
      <input type="password" class="form-control" name="password" placeholder="Enter password">
    </div>
  </div><br>
  <div class="form-group">
    <div class="col-sm-offset-3 col-sm-9">
      <button type="submit" class="btn btn-success" name="submit">Login</button>
    </div>
  </div>
  <div class="form-group">
    <h4 style="margin-left:80px;">Created By -<a href="#"> Divya Bhawsar</a></h4>
  </div>
</form>
    </div>
</body>
</html>
