<!DOCTYPE html>
<html lang="en">
<?php


include('config/cont.php'); 
error_reporting(0); 
if(isset($_POST['submit'] )) 
{
    
    $mql = "UPDATE `res_category` set c_name ='$_POST[c_name]' where c_id='$_GET[cat_upd]'";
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
    <link rel="stylesheet" href="menu.css">
    <style>
       
.cont{
    width: 1000px;
   height:550px;
    margin:auto;
    
    background: #f1f2fc;;
    padding:2%;
}
.btn-inverse {
  background-color: black;
  color:white;
}

        </style>

</head>

<body>
    <header>
    <?php  include "menu.php";?>
    </header>
                    <section>    
        <br>
        <br>
            <div class="cont">
                       <h3 style="text-align:center; background:purple; color:white; padding:1%;">Update Users</h3><br><br>
                       <?php $ssql ="select * from res_category where c_id='$_GET[cat_upd]'";
													$res=mysqli_query($con, $ssql); 
													$newrow=mysqli_fetch_array($res);
                                                    ?>
                                    <form action="" method="post">
                                        <div class="row">
                                
                                            <div class="form-group col-sm-12">
                                                <label for="exampleInputEmail1">Categary</label>
                                                <input class="form-control" type="text" name="c_name" id="example-tel-input-3"  value="<?php  echo $newrow['c_name'];  ?>">
                                            </div>
                                
                                            
                                        <br><br><br>
                                            <div class="form-group col-sm-4">
                                            <input type="submit" name="submit" class="btn btn-primary" value="Save">
                                                    <a href="add_cat.php" class="btn btn-inverse">Cancel</a>
                                            </div>
                                        </div>
                                    </form>

</div>          
    </section>
    
<?php include "footer.php" ?>

</body>
</html>