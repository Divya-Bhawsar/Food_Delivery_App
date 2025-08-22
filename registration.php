
<!DOCTYPE html>
<html lang="en">
<?php


include("connection.php"); 
error_reporting(0); 
if(isset($_POST['submit'] )) 
{
     if(empty($_POST['f_name']) || 
   	    empty($_POST['l_name'])|| 
		empty($_POST['email']) ||  
		empty($_POST['phone'])||
		empty($_POST['password']) ||
		empty($_POST['cpassword']))
		{
		  $message = "All fields must be Required!";
		}
	else
	{
	
	$check_username= mysqli_query($con, "SELECT username FROM `users` where username = '".$_POST['username']."' ");
	$check_email = mysqli_query($con, "SELECT email FROM `users` where email = '".$_POST['email']."' ");
		

	
	if($_POST['password'] != $_POST['cpassword']){  
       	
          echo "<script>alert('Password not match');</script>"; 
    }
	elseif(strlen($_POST['password']) < 6)  
	{
      echo "<script>alert('Password Must be >=6');</script>"; 
	}
	elseif(strlen($_POST['phone']) < 10)  
	{
      echo "<script>alert('Invalid phone number!');</script>"; 
	}

    elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) 
    {
          echo "<script>alert('Invalid email address please type a valid email!');</script>"; 
    }
	elseif(mysqli_num_rows($check_username) > 0) 
     {
       echo "<script>alert('Username Already exists!');</script>"; 
     }
	elseif(mysqli_num_rows($check_email) > 0) 
     {
       echo "<script>alert('Email Already exists!');</script>"; 
     }
	else{
      
     $username=$_POST['username'];
      $f_name=$_POST['f_name'];
      $l_name=$_POST['l_name'];
      $email=$_POST['email'];
      $phone=$_POST['phone'];
      $password=$_POST['password'];
      $address=$_POST['address'];
	 
	 $mql = "INSERT INTO `users` (username,f_name,l_name,email,phone,password,address) VALUES('$username','$f_name','$l_name','$email','$phone','$password','$address')";
	$res=mysqli_query($con, $mql);
	if($res==true)
    {
       
        header("refresh:0.1;url=login.php");
    }
    else
    {
        echo "no";
    }
	
	}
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
    <link rel="stylesheet" href="menu.css">
 <style>
.cont{
    border:1px solid #f1f2fc;
    width: 1100px;
    height:550px;
    margin:auto;
    font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
    background: #f1f2fc;
    padding:2%;
}
</style>
</head>
<body>
 <header>
 <?php  include "navbar.php";?>
 </header>
<section>     <br> <br>
  <div class="cont">
                 <form action="" method="post">
                     <div class="row">
                         <div class="form-group col-sm-12">
                             <label for="exampleInputEmail1">User-Name</label>
                             <input class="form-control" type="text" name="username" id="example-text-input">
                         </div>
                         <div class="form-group col-sm-6">
                             <label for="exampleInputEmail1">First Name</label>
                             <input class="form-control" type="text" name="f_name" id="example-text-input">
                         </div>
                         <div class="form-group col-sm-6">
                             <label for="exampleInputEmail1">Last Name</label>
                             <input class="form-control" type="text" name="l_name" id="example-text-input-2">
                         </div>
                         <div class="form-group col-sm-6">
                             <label for="exampleInputEmail1">Email Address</label>
                             <input type="text" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp">
                         </div>
                         <div class="form-group col-sm-6">
                             <label for="exampleInputEmail1">Phone number</label>
                             <input class="form-control" type="text" name="phone" id="example-tel-input-3">
                         </div>
                         <div class="form-group col-sm-6">
                        <label for="exampleInputPassword1">Password</label>
                                 <input type="password" class="form-control" name="password" id="exampleInputPassword1">
                         </div>
                             <div class="form-group col-sm-6">
                                     <label for="exampleInputPassword1">Confirm password</label>
                                 <input type="password" class="form-control" name="cpassword" id="exampleInputPassword2">
                         </div>
                             <div class="form-group col-sm-12">
                                     <label for="exampleTextarea">Delivery Address</label>
                                 <textarea class="form-control" id="exampleTextarea" name="address" rows="3"></textarea>
                         </div>
                             <div class="form-group col-sm-12">
                                    <h1> <input type="submit" value="Register" name="submit" class="btn btn-primary" style="font-size:large;"></h1> 
                         </div>
                     </div>
                 </form>
</div>          
 </section>
<?php include "footer.php" ?>
</body>
</html>