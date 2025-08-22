<?php
include('menu.php');
include('config/cont.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
      .scroll
    {
     width: 100%;
     height: 550px;
     overflow:auto;
    }
 .wrappe
 {
background-color:#f1f2fc ;
padding:1%;
width: 85%;
margin: 0 auto;
border: 1px solid black;
 }
.hed
 {
margin:10px;;
padding:6px;
background:#1939b5;
color:white;
font-size:22px;
font-weight:bold;
text-align:center;
}
</style>
</head>
<body>
<div class="main_content">
    <div class="wrappe">
     <div class="hed"> <p>All Orders </p>
    </div>
    <br/><br />
    <div style="width:93%; margin-left:43px;">
    <div class="scroll">
      <table class="table  table-striped " style="width:100%;">
      <thead class="thead-dark">
        <tr style="background:black; color:white">
            <th>S.no</th>
            <th>User</th>
            <th>Title</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total</th>
            <th>Address</th>
            <th>Status</th>
            <th>Reg-Date</th>
            <th>Action</th>
        </tr>
        </thead>
         
        <tbody>
        <?php
        $sql="SELECT users.*, users_orders.* FROM users INNER JOIN users_orders ON users.u_id=users_orders.u_id ";
        $res=mysqli_query($con,$sql);
        if($res==TRUE)
        {
            $count=mysqli_num_rows($res);
            $sn=1;
            if($count>0)
            {
                while($rows=mysqli_fetch_assoc($res))
                {

                    $id=$rows['o_id'];
                    $username=$rows['username'];
                    $title=$rows['title'];
                    $quantity=$rows['quantity'];
                    $price=$rows['price'];
                    $address=$rows['address'];
                    $date=$rows['date'];
                    $status=$rows['status'];
                    $total=$rows['total'];
                    ?>
          <tr>
            <td><?php echo $sn++ ?></td>
            <td><?php echo $username ?></td>
            <td><?php echo $title ?></td>
            <td><?php echo $quantity ?></td>
            <td><?php echo $price ?></td>
            <td><?php echo $total ?></td>
            <td><?php echo $address ?></td>
<?php
     if($status=="" || $status=="NULL")
		{
			?>
            <td> <button type="button" class="btn btn-info"><span class="fa fa-bars" aria-hidden="true"></span> Dispatch</button></td>
            <?php 
       }
    if($status=="in process")
        { ?>
          <td> <button type="button" class="btn btn-warning"><span class="fa fa-cog fa-spin" aria-hidden="true"></span> On The Way!</button></td>
         <?php
        }
   if($status=="closed")
	{
?>
    <td> <button type="button" class="btn btn-success"><span class="fa fa-check-circle" aria-hidden="true"></span> Delivered</button></td>
<?php
    }
    if($status=="rejected")
	{																		
    ?>
     <td> <button type="button" class="btn btn-danger"> <i class="fa fa-close"></i> Cancelled</button></td>
    <?php
}
?>
      <td><?php echo $date ?></td>
        <td>
            <a href="<?php echo SITEURL; ?>admin/update_order.php?order_upd=<?php echo $id; ?>" class="btn btn-info " >
            <span class="glyphicon glyphicon-edit"></span>
             </a> 
              <a href="<?php echo SITEURL; ?>admin/delete_order.php?order_del=<?php echo $id; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?');" >
             <span class="glyphicon glyphicon-trash"></span>
            </a>
        </td>
         </tr>
         <?php
                }
            }
        }
        ?>
         </tbody>
     </table></div>
    </div>
   </div>
</div>
<br>
<br>
</body>
</html>
<?php
include('partials/footer.php')   
?>