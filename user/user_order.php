<!DOCTYPE html>
<?php include "user_navbar.php";?>
<html lang="en">
<?php
include("../connection.php");
error_reporting(0);
session_start();
?>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="#">
    <title>My Orders</title>
</head>
<body>
   <div style="background:orange; height:50px; padding:0; margin:auto;">
    <h3 style ="text-align:center; font-weight:bold; color:white; padding:1%;">Track My Order </h3>
</div>
<br><br>
        <section class="restaurants-page">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="bg-gray">
                            <div class="row">
                                <table class="table table-bordered table-hover">
                                    <thead style="background: #404040; color:white;">
                                        <tr>
                                            <th>S.NO</th>
                                            <th>Item</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                            <th>Recipt</th>
                                        </tr>
                                    </thead>
                                    <tbody>
        <?php 
			$query_res= mysqli_query($con,"SELECT * from `users_orders` where u_id='".$_SESSION['user_id']."'");
            $sn=1;
			if(!mysqli_num_rows($query_res) > 0 )
			{
				echo '<td colspan="6"><center>You have No orders Placed yet. </center></td>';
			}
			else
		    {			      
			   while($row=mysqli_fetch_array($query_res))
				 {
                    ?>
                      <tr>
                      <td data-column="Item" style="text-align:center;"> <?php echo $sn++; ?></td>
                          <td data-column="Item" style="text-align:center;"> <?php echo $row['title']; ?></td>
                          <td data-column="Quantity" style="text-align:center;"> <?php echo $row['quantity']; ?></td>
                          <td data-column="price" style="text-align:center;">$<?php echo htmlspecialchars($row['price']); ?></td>
                          <td data-column="Date" style="text-align:center;"> <?php echo $row['total']; ?></td>
                          <td data-column="status" style="text-align:center;">
                          <?php 
							$status=$row['status'];
					    if($status=="" or $status=="NULL")
						  {
						     ?>
                                <button type="button" class="btn btn-info"><span class="fa fa-bars" aria-hidden="true"></span> Dispatch</button>
                                <?php 
                          }
						if($status=="in process")
						{ ?>
                                <button type="button" class="btn btn-warning"><span class="fa fa-cog fa-spin" aria-hidden="true"></span> On The Way!</button>
                                <?php
						}
						if($status=="closed")
						{
							?>
                            <button type="button" class="btn btn-success"><span class="fa fa-check-circle" aria-hidden="true"></span> Delivered</button>
                            <?php 
						} 
							?>
                        <?php
						if($status=="rejected")
						{
							?>
                           <button type="button" class="btn btn-danger"> <i class="fa fa-close"></i> Cancelled</button>
                            <?php 
						} 
						?>
                     </td>
                    <td data-column="Date" style="text-align:center;"> <?php echo $row['date']; ?></td>
                    <td data-column="Action" style="text-align:center;"> <a href="delete_order.php?order_del=<?php echo $row['o_id'];?>" onclick="return confirm('Are you sure you want to cancel your order?');" class="btn btn-danger " > <span class="glyphicon glyphicon-trash" ></span></a>
                    </td>
                    <td  style="text-align:center;"> <?php  if($status == "closed") {  ?> 
                     <a href="../admin/fpdf186/<?php echo $row['receipt_link']; ?>">Download Recipt</a><?php } ?></td>
                 </tr>
             <?php }} ?>
         </tbody>
        </table>
    </div>
</div>
</div>
</div>
</div>
</section><br><br>
<?php include "footer.php" ?>
</body>
</html>


