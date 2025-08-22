<!DOCTYPE html>
<html lang="en">
<?php
include('config/cont.php'); 
error_reporting(0); 
if (isset($_POST['submit'])) {
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $fname = $_FILES['file']['name'];
        $temp = $_FILES['file']['tmp_name'];
        $fsize = $_FILES['file']['size'];
        $extension = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
        $fnew = uniqid() . '.' . $extension;
        $storeDir = '/Applications/XAMPP/xamppfiles/htdocs/Food Delivery App/dishes';

        // Debugging information for directory check
      #  echo "Store Directory: " . $storeDir . "<br>";
      #  echo "Is Directory: " . (is_dir($storeDir) ? 'Yes' : 'No') . "<br>";
      #  echo "Is Writable: " . (is_writable($storeDir) ? 'Yes' : 'No') . "<br>";

        // Check if the directory exists, if not, create it
        if (!is_dir($storeDir)) {
            if (!mkdir($storeDir, 0755, true)) {
                echo "Failed to create directory.";
                exit;
            }
        }

        // Check if the directory is writable
        if (!is_writable($storeDir)) {
            echo "Directory is not writable.";
            exit;
        }

        $store = $storeDir . '/' . basename($fnew);

        // Debugging information
      #  echo "Temp file: " . $temp . "<br>";
#        echo "Store path: " . $store . "<br>";

        if (in_array($extension, ['jpg', 'png', 'gif'])) {
            if ($fsize >= 1000000) {
                echo "Max Image Size is 1024kb!";
            } else {
                $res_name = $_POST['res_name'];
                $d_name = $_POST['d_name'];
                $about = $_POST['about'];
                $price = $_POST['price'];

                // Debugging information for SQL query
               # echo "Restaurant Name: " . $res_name . "<br>";
               # echo "Dish Name: " . $d_name . "<br>";
               # echo "About: " . $about . "<br>";
               # echo "Price: " . $price . "<br>";
               # echo "New Filename: " . $fnew . "<br>";

               $sql = "update dishes set rs_id='$res_name',title='$d_name',slogan='$about',price='$price',img='$fnew' where d_id='$_GET[menu_upd]'";

                // Execute query and check for errors
                if (mysqli_query($con, $sql)) {
                    if (move_uploaded_file($temp, $store)) {
                        ?>
                        <script>alert('Update Dish Successfully.')</script>
                        <?php
                    } else {
                        echo "Failed to move uploaded file.";
                        echo "Check the directory permissions and ownership.";
                    }
                } else {
                    echo "Failed to update the database: " . mysqli_error($con);
                }
            }
        } else {
            echo "Invalid file extension. Only jpg, png, and gif are allowed.";
        }
    } else {
        echo "Please select an image.";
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
.cont
{
    width: 1000px;
   height:500px;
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
    <?php  include "menu.php";?>
    </header>
<section>    <br><br>
    <div class="cont">
    <h3 style="text-align:center; background:purple; color:white; padding:1%;">Update Menu</h3><br><br>
    <?php $qml ="select * from `dishes` where d_id='$_GET[menu_upd]'";
		$rest=mysqli_query($con, $qml); 
		$roww=mysqli_fetch_array($rest);
	?>
           <form action="" method="post" enctype="multipart/form-data">
               <div class="row">
               
                   <div class="form-group col-md-6">
                       <label class="control-label">Dish Name</label>
                       <input type="text" name="d_name" class="form-control" value="<?php echo $roww['title'];?>">
                   </div>
                   <div class="form-group col-md-6">
                          <label class="control-label">Description</label>
                          <input type="text" name="about" class="form-control form-control-danger" value="<?php echo $roww['slogan'];?>">
                   </div>
                   <div class="form-group col-sm-6">
                   <label class="control-label">Price </label>
                   <input type="text" name="price" class="form-control" placeholder="$" value="<?php echo $roww['price'];?>">
                   </div>
                    <div class="col-md-6">
                        <div class="form-group has-danger">
                        <label class="control-label">Image</label>
                            <input type="file" name="file" id="lastName" class="form-control form-control-danger" placeholder="12n">
                        </div>
                    </div>
                               <div class="col-md-12">
                                   <div class="form-group">
                                       <label class="control-label">Select Restaurant</label>
                                       <select name="res_name" class="form-control custom-select" data-placeholder="Choose a Category" tabindex="1">
                                           <option>--Select Category--</option>
                        <?php $ssql ="select * from restaurant";
						$res=mysqli_query($con, $ssql); 
						while($row=mysqli_fetch_array($res))  
                        {
                           echo' <option value="'.$row['rs_id'].'">'.$row['title'].'</option>';
						}  
						?>
                                                 </select>
                                          </div>
                                        </div>
                     <div class="form-group col-sm-12">
                     <input type="submit" name="submit" class="btn btn-primary" value="Save">
                             <a href="all_menu.php" class="btn btn-inverse">Cancel</a>
                     </div>
                 </div>
             </form>

</div>          
</section>
<br>
<br>
<?php
include('partials/footer.php')    
?>
</body>
</html>