<?php
include('menu.php');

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
width: 86%;
margin: 0 auto;
border: 2px solid black;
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
     <div class="hed"> <p>All Restaurants </p>
     </div>
   <br/>
   <br />
   <div class="scroll">
   <div style="width:88%; margin-left:25px;">
   
      <table class="table  table-striped ">
      <thead class="thead-dark">
        <tr style="background:black; color:white">
             <th>Category</th>
             <th>Name</th>
             <th>Email</th>
             <th>Phone</th>
             <th>Url</th>
             <th>Open Hrs</th>
             <th>Close Hrs</th>
             <th>Open Days</th>
             <th>Address</th>
             <th>Date</th>
             <th>Image</th>
             <th>Action</th>                                                  
        </tr>
        </thead>
        <tbody>
        <?php
        $sql="SELECT * FROM `restaurant` order by rs_id desc";
        $q=mysqli_query($con,$sql);
        if(!mysqli_num_rows($q) > 0 )
		{
			echo '<td colspan="11"><center>No Restaurants</center></td>';
		}
        else
            {
                while($rows=mysqli_fetch_array($q))
                {
                    $mql="SELECT * FROM `res_category` where c_id='".$rows['c_id']."'";
						$res=mysqli_query($con,$mql);
						$row=mysqli_fetch_array($res);
                         $c_name= $row['c_name'];
                        $title=  $rows['title'];
					    $email=  $rows['email'];
                    	$phone=$rows['phone'];
                    	$url=$rows['url'];
                    	$o_hr=$rows['o_hr'];
                    	$c_hr=$rows['c_hr'];
                    	$o_days=$rows['o_days'];
                        $address=$rows['address'];
                        $image=$rows['image'];
                        $date=$rows['date'];
                        $_SESSION['img']=$image;
                    ?>

         <tr>
            <td><?php echo $c_name ?></td>
            <td><?php echo $title ?></td>
            <td><?php echo $email ?></td>
            <td><?php echo $phone ?></td>
            <td><?php echo $url ?></td>
            <td><?php echo $o_hr ?></td>
            <td><?php echo $c_hr?></td>
            <td><?php echo $o_days ?></td>
            <td><?php echo $address ?></td>
            <td><?php echo $date ?></td>
            <td> <?php echo "<img class='img profile-img' height=110  width=120 src='../res_img/".$_SESSION['img']."'>"?></td>
            <td>
            <a href="update_res.php?res_upd=<?php echo $rows['rs_id'];?>" class="btn btn-info " >
            <span class="glyphicon glyphicon-edit"></span>
             </a> &nbsp;&nbsp;
             <a href="delet_res.php?res_del=<?php echo $rows['rs_id'];?>" class="btn btn-danger">
             <span class="glyphicon glyphicon-trash"></span>
             </a>   
            </td>
         </tr>
          <?php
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
<?php
include('partials/footer.php')  
?>
</body>
</html>
