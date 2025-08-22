<?php 
include "../connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Important to make website responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Website</title>
<style>
 .up
{   
   margin-top:-20px;
}
.btn-purple 
{
  color: #eaebeb;
width:100px;
background:purple;
  border-color: purple;
}
.logo
{
    width: 10%;
    float: left; 
}
table
{
    margin-left:20px;
    width: 30%;
}
td
{
 width: 4%;
padding:1%;
}
tr
{
    background-color:white ;
    padding:2%;
    margin:auto;

}
 </style>
 </head>
<body>
<?php include "user_navbar.php" ?>
<div class="up"><img src="../images/pimg.jpg" style="height:100px; width:1450px;"></div>
    <section class="restaurants-page">
    <h2 style="text-align:center; padding:1%; background:#1939b5; color:white; font-weight:bold;">Choose Restaurant</h2><br>
            <div class=" container">
            <table class="table table-striped">  
               <?php
               $sql="SELECT * from `restaurant`";
               $res=mysqli_query($con,$sql);
               while($rows=mysqli_fetch_array($res))
               {
                $title= $rows['title'];
                $address=$rows['address'];
                $image=$rows['image'];
                $_SESSION['img']=$image;
               ?>
               <tr>
               <td><?php echo "<img class='img profile-img' height=110  width=180 src='../res_img/".$_SESSION['img']."' style='width:250px;'>"?> </td>
               <td><p style="font-size:23px; font-weight:bold; color:green;"><?php echo $title ?></p>
               <p style="font-size:18px;">  <?php echo $address ?></p></td>
               <td><center><a href="dishes.php?res_id=<?php echo $rows['rs_id'];?>" class="btn btn-purple " style="font-size:15px; text-align:center; margin-left:30px;  border-radius:0%; padding:3%;">View Menu</a></center> </td>
               </tr>
               <?php
                    }
                 ?>
         </table>
      </div>
    </section><br>
<?php include "footer.php" ?>
</div> 
</body>
</html>