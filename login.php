<?php
include('connection.php');
include "navbar.php";
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="menu.css">
<style>
.login
{
    width: 400px;
    height: 430px;
    background-color: #f1f2fc;
    border:10px solid   #f1f2fc;
    padding: 2%;
    margin: auto  ; 
}
</style>
</head>
<body>
    <section> <br>  <br> <br>
    <div class="login">
        <h2 style="text-align:center; font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif; color:#0e0b6b;"> Login to your account</h2>
        <br><br>
        <form class="form-horizontal" action=""  method="post" >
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
    <div class="col-sm-offset-0 col-sm-12" >
      <button type="submit" class="btn btn-success" name="submit" style="width:320px;">Login</button>
    </div>
  </div>
  
</form>
<br>
<br>
<div class="alag">
    <h4 style="margin-left:-40px;color:black; background:rgb(213, 228, 230); width:400px; height:50px; padding:4%; text-align:center;">Not registered ?<a href="registration.php">Create an account</a></h4>
    
  </div>
</section>

    </div>
    <?php include "footer.php"; ?>
</body>
</html>
<?php
if(isset($_POST['submit']))
{
  $username=$_POST['username'];
  $password=$_POST['password'];
 $sql="SELECT * FROM `users` where  username='$username' AND password='$password' ";
 $res=mysqli_query($con,$sql);
 $row=mysqli_fetch_array($res);
 $_SESSION["user_id"] = $row['u_id']; 
 if(is_array($row)) 
    {
        $_SESSION["user_id"] = $row['u_id']; 
      ?>
      <script>
        window.location="user/home.php";
      </script>
        <?php
    }
    else
    {
        ?>
        <script>alert("The username and password doesn't match");</script>
        <?php
    }
}
?>