<?php
include('user_navbar.php');
include('../connection.php');
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 <style>
    body
    {
        background:linear-gradient(to right,#000,#01356d,#019f55);
    }
    .const
    {
        width:80%;
        margin-left:150px;
       
        background:white;
        border:2px solid  white;
    }
table-striped
 {
  width: 650px;
  border-collapse: collapse;
  margin: auto;
 
}
 tr:nth-of-type(odd) 
 {
    background:white;
}
 th 
 {
     background: #004684;
     color: white;
     font-weight: bold;
 }
td,th
{
  padding: 10px;
  border: 1px solid rgb(222, 228, 234);
  text-align: left;
  font-size: 14px;
 }
 </style>
</head>
<body>

    <?php
    if(isset($_SESSION['sus']))
    {
        echo $_SESSION['sus'];
        echo "<br>";
        unset($_SESSION['sus']);
    }
    
    ?>

<div class="const">
     <form name="updateticket" id="updatecomplaint" method="post">
        <table class="table table-striped">
        <?php 
           
           $ret2=mysqli_query($con,"select * FROM `users` where u_id='".$_SESSION['user_id']."'");
           while($row=mysqli_fetch_array($ret2))
          {
       ?>
           <tr>
            <td  colspan="2"><h3 style="font-weight:bold;  text-align:center; background:purple;color:white; padding:2%;
            ">My Account Details</h3></td>
           </tr>
           <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            </tr>
            <tr height="50">
             <td><b>Reg Date:</b></td>
                <td><?php echo htmlentities($row['date']); ?></td>
            </tr>
            <tr height="50">
                 <td><b>Username:</b></td>
                 <td><?php echo htmlentities($row['username']); ?></td>
             </tr>
              <tr height="50">
              <td><b>First Name:</b></td>
              <td><?php echo htmlentities($row['f_name']); ?></td>
              </tr>
              <tr height="50">
                 <td><b>Last Name:</b></td>
                 <td><?php echo htmlentities($row['l_name']); ?></td>
              </tr>
              
             <tr height="50">
                 <td><b>Email:</b></td>
                 <td><?php echo htmlentities($row['email']); ?></td>
             </tr>
             <tr height="50">
                 <td><b>Phone:</b></td>
                 <td><?php echo htmlentities($row['phone']); ?></td>
             </tr>
             <tr height="50">
                 <td><b>Password:</b></td>
                 <td><?php echo htmlentities($row['password']); ?></td>
             </tr>
             <tr height="90">
                 <td><h4><b>Delivery Address:</b></h4></td>
                 <td><?php echo htmlentities($row['address']); ?></td>
             </tr>
             
            
          <tr height="70" >
            
            <center>
         <td colspan="2" style="text-align:center;">
         &nbsp;  <a href="user_order.php" class="btn btn-warning" style="cursor: pointer; width:500px; margin-top:10px;">Track Order</a>
        &nbsp; &nbsp; &nbsp;
          
        
                <a href="update.php" class="btn btn-primary"  style="cursor: pointer; width:500px; margin-top:10px;">Update Profile</a>
          </center></td>
         </tr>
        <?php 
        } 
    ?>
     </table>
   </form>
</div>
<br>
</body>
</html>
<?php
include('footer.php')
?>