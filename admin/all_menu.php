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
.wrappe{
background-color:white ;
padding:1%;
width: 88%;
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
  text-align:center;
  font-weight:bold;
 }
</style>
</head>
<body>
<div class="main_content">
    <div class="wrappe">
     <div class="hed"> <p>All Menu </p>
    </div>
<br/><br />
<div style="width:93%; margin-left:43px;">
<div class="scroll">
      <table class="table  table-striped">
      <thead class="thead-dark">
        <tr style="background:black; color:white">
        <th>S.no</th>
           <th>Restaurant</th>
           <th>Dish</th>
           <th>Description</th>
           <th>Price</th>
           <th>Image</th>
           <th>Action</th>                                             
        </tr>
        </thead>
        <tbody>
        <?php
        $sql="SELECT * FROM  `dishes` order by d_id desc";
        $q=mysqli_query($con,$sql);
        $sn=1;
        if(!mysqli_num_rows($q) > 0 )
		{
			echo '<td colspan="11"><center>No Restaurants</center></td>';
		}
        else
            {
                while($rows=mysqli_fetch_array($q))
                {
                        $mql="SELECT * FROM `restaurant` where rs_id='".$rows['rs_id']."'";
						$res=mysqli_query($con,$mql);
						$row=mysqli_fetch_array($res);
                        $r=$row['title'];
                        $title=$rows['title'];
                        $solgan=$rows['slogan'];
                        $price=$rows['price'];
                        $image=$rows['img'];
                        $_SESSION['img']=$image;
                    ?>

          <tr>
            <td><?php echo $sn++ ?></td>
            <td><?php echo $r ?></td>
            <td><?php echo $title ?></td>
            <td><?php echo $solgan ?></td>
            <td><?php echo $price ?></td>
            <td> <?php echo "<img class='img profile-img' height=110  width=120 src='../dishes/".$_SESSION['img']."'>"?></td>
            <td>
            <a href="update_menu.php?menu_upd=<?php echo $rows['d_id'];?>" class="btn btn-info " >
            <span class="glyphicon glyphicon-edit"></span>
            </a> &nbsp;&nbsp;
             <a href="delete_menu.php?menu_del=<?php echo $rows['d_id'];?>" class="btn btn-danger">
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
