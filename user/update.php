<!DOCTYPE html>
<html lang="en">
<?php
include('../connection.php'); 
error_reporting(0); 
if(isset($_POST['submit'] )) 
{
    
      $username=$_POST['username'];
      $f_name=$_POST['f_name'];
      $l_name=$_POST['l_name'];
      $email=$_POST['email'];
      $phone=$_POST['phone'];
      $password=$_POST['password'];
      $address=$_POST['address'];
      $mql = "UPDATE `users` set username='$username', f_name='$f_name', l_name='$l_name',email='$email',phone='$phone',password='$password',address='$address' where u_id='".$_SESSION['user_id']."'";
      $res= mysqli_query($con, $mql);
	if($res==true)
    {
      ?>
      <script>alert('Updated Succesfully.')</script>
      <?php  
    }
    else
    {
        echo "no";
    }
}
?>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Registration</title>
  
<style>  
.cont
{
    width: 1000px;
    height:550px;
    margin:auto;
    margin-top:-20px;
    background: #f1f2fc;;
    padding:2%;
}
.btn-inverse
 {
  background-color: black;
  color:white;
}
 </style>
</head>
<body>
<header>
<?php  include "user_navbar.php";?>
</header>
<section>    <br> <br>
<div class="cont">
    <h3 style="text-align:center; background:purple; color:white; padding:1%;">Update Profile</h3><br><br>
        <?php $ssql ="select * FROM `users` where u_id='".$_SESSION['user_id']."'";
		   $res=mysqli_query($con, $ssql); 
		   $newrow=mysqli_fetch_array($res);
         ?>
    <form action="" method="post">
        <div class="row">
            <div class="form-group col-sm-6">
                <label for="exampleInputEmail1">User-Name</label>
                <input class="form-control" type="text" name="username" value=<?php  echo $newrow['username']; ?>>
            </div>
            <div class="form-group col-sm-6">
                <label for="exampleInputEmail1">First Name</label>
                <input class="form-control" type="text" name="f_name" id="example-text-input" value="<?php  echo $newrow['f_name'];  ?>">
            </div>
            <div class="form-group col-sm-6">
                <label for="exampleInputEmail1">Last Name</label>
                <input class="form-control" type="text" name="l_name" id="example-text-input-2" value="<?php  echo $newrow['l_name']; ?>">
            </div>
            <div class="form-group col-sm-6">
                <label for="exampleInputEmail1">Email Address</label>
                <input type="text" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?php  echo $newrow['email'];  ?>" >
            </div>
            <div class="form-group col-sm-6">
                <label for="exampleInputEmail1">Phone number</label>
                <input class="form-control" type="text" name="phone" id="example-tel-input-3"  value="<?php  echo $newrow['phone'];  ?>">
            </div>
            <div class="form-group col-sm-6">
                <label for="exampleInputPassword1">Password</label>
                <input type="text" class="form-control" name="password" id="exampleInputPassword1"   value="<?php  echo $newrow['password']; ?>" >
            </div>
            <div class="form-group col-sm-12">
                <label for="exampleInputPassword1">Delivery Address</label>
                <input type="text" class="form-control" name="address" id="exampleInputPassword1"   value="<?php  echo $newrow['address']; ?>" >
            </div>
            <br />
            <div class="form-group  col-sm-6">
            <input type="submit" name="submit" class="btn btn-primary" value="Save">&nbsp;&nbsp;&nbsp;
                    <a href="profile.php" class="btn btn-inverse">Cancel</a>
            </div>
        </div>
     </form>
</div>  
</section>
<br>
<br>
<?php
include('footer.php')  
?>
</body>
</html>