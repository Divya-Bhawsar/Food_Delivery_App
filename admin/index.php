<?php
include('config/cont.php');
include('menu.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
.row
{
background:rgb(249, 250, 251);
width:1200px;
height:690px;
margin-left:150px;
padding:1%;
margin:auto;
margin-top:15px;
border:2px solid  rgb(249, 250, 251);
 }
.col-md-3
{
 border:2px solid  white;
width:23%;
margin:1%;
background:white;
padding: 2%;
float: left;
 }
.col-md-4
{
 border:2px solid  white;
 background:white;
 width:31%;
margin:1%;
float: left;
padding:2%;
}
.card-header
{
margin:1%;
padding:1%;
background:#1939b5;
color:white;
}
 
</style> 
</head >
<body> 
<div class="row">
  <div class="card-header">
          <h5 class="m-b-0 text-white" style="text-align:center; font-size: 25px;">Admin Dashboard</h5>
        </div><br>
        <div class="col-md-3">
         <div class="card p-30">
           <div class="media">
            <div class="media-left meida media-middle">
              <h1> <span class="glyphicon glyphicon-home"></span></h1>
            </div>
            <div class="media-body media-text-right" style="text-align:right;">
              <h2><?php $sql="select * from restaurant";
              $result=mysqli_query($con,$sql); 
              $rws=mysqli_num_rows($result);
              echo $rws;?></h2>
              <p class="m-b-0">Restaurants</p>
      </div>
     </div>
   </div>
 </div>
 <div class="col-md-3">
            <div class="card p-30">
             <div class="media">
               <div class="media-left meida media-middle">
                  <h1> <span class="	glyphicon glyphicon-cutlery"></span></h1>
               </div>
               <div class="media-body media-text-right"  style="text-align:right;">
                  <h2><?php $sql="select * from dishes";
          	 	 $result=mysqli_query($con,$sql); 
          	 	$rws=mysqli_num_rows($result);
          	 	echo $rws;?></h2>
                 <p class="m-b-0">Dishes</p>
               </div>
             </div>
  </div>
 </div>
 <div class="col-md-3">
               <div class="card p-30">
                 <div class="media">
                  <div class="media-left meida media-middle">
                     <h1> <span class="glyphicon glyphicon-user"></span><h1>
                  </div>
                  <div class="media-body media-text-right" style="text-align:right;">
                  <h2><?php $sql="select * from users";
                  $result=mysqli_query($con,$sql); 
            	  $rws=mysqli_num_rows($result);
            	  echo $rws;?></h2>
                 <p class="m-b-0">Users</p>
                </div>
                </div>
               </div>
 </div>
   <div class="col-md-3">
          <div class="card p-30">
          <div class="media">
              <div class="media-left meida media-middle">
                  <h1> <span class="glyphicon glyphicon-shopping-cart"></span><h1> 
                  </div>
               <div class="media-body media-text-right" style="text-align:right;">
                   <h2><?php $sql="select * from users_orders";
 					$result=mysqli_query($con,$sql); 
 						$rws=mysqli_num_rows($result);
 						echo $rws;?></h2>
                   <p class="m-b-0">Total Orders</p>
              </div>
          </div>
      </div>
  </div>
   <div class="col-md-4">
         <div class="card p-30">
             <div class="media">
                 <div class="media-left meida media-middle">
                 <h1> <span class="glyphicon glyphicon-th-large"></span><h1>
                 </div>
                 <div class="media-body media-text-right" style="text-align:right;">
                     <h2><?php $sql="select * from res_category";
						$result=mysqli_query($con,$sql); 
							$rws=mysqli_num_rows($result);
							
							echo $rws;?></h2>
                     <p class="m-b-0">Restro Categories</p>
                 </div>
             </div>
         </div>
     </div>
     <div class="col-md-4">
         <div class="card p-30">
             <div class="media">
                 <div class="media-left meida media-middle">
                 <h1> <span class="glyphicon glyphicon-hourglass"></span><h1>
                 </div>
                 <div class="media-body media-text-right" style="text-align:right;">
                     <h2><?php $sql="select * from users_orders WHERE status = 'in process' ";
						$result=mysqli_query($con,$sql); 
							$rws=mysqli_num_rows($result);
							echo $rws;?></h2>
                     <p class="m-b-0">Processing Orders</p>
                 </div>
             </div>
         </div>
     </div> 
    <div class="col-md-4">
        <div class="card p-30">
            <div class="media">
                <div class="media-left meida media-middle">
                <h1> <span class="glyphicon glyphicon-ok"></span><h1>
                </div>
                <div class="media-body media-text-right" style="text-align:right;">
                    <h2><?php $sql="select * from users_orders WHERE status = 'closed' ";						$result=mysqli_query($con,$sql); 							$rws=mysqli_num_rows($result);														echo $rws;?></h2>
                    <p class="m-b-0">Delivered Orders</p>
                </div>
            </div>
        </div>
        </div>
    <div class="col-md-4">
        <div class="card p-30">
            <div class="media">
                <div class="media-left meida media-middle">
                   <h1> <span class="glyphicon glyphicon-remove"></span><h1>
                </div>
                <div class="media-body media-text-right" style="text-align:right;">
                    <h2><?php $sql="select * from users_orders WHERE status = 'rejected' ";
                            $result=mysqli_query($con,$sql); 
                            $rws=mysqli_num_rows($result);
                             echo $rws;?></h2>
                                     <p class="m-b-0">Cancelled Orders</p>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <div class="col-md-4">
                             <div class="card p-30">
                                 <div class="media">
                                     <div class="media-left meida media-middle">
                                     <h1> <span class="glyphicon glyphicon-usd"></span><h1>
                                     </div>
                                 <div class="media-body media-text-right" style="text-align:right;">
                                     <h2><?php 
                                 $result = mysqli_query($con, 'SELECT SUM(total) AS value_sum FROM users_orders WHERE status = "closed"'); 
                                 $row = mysqli_fetch_assoc($result); 
                                 $sum = $row['value_sum'];
                                 echo $sum;
                                 ?></h2>
                                     <p class="m-b-0">Total Earnings</p>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
<br><br><br><br>
</body>
</html>
<?php
include('partials/footer.php') 
?>