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
        $storeDir = '/Applications/XAMPP/xamppfiles/htdocs/Food Delivery App/res_img';
        // Debugging information for directory check
       ##  echo "Store Directory: " . $storeDir . "<br>";
        # echo "Is Directory: " . (is_dir($storeDir) ? 'Yes' : 'No') . "<br>";
        # echo "Is Writable: " . (is_writable($storeDir) ? 'Yes' : 'No') . "<br>";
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
      #  echo "Store path: " . $store . "<br>";

        if (in_array($extension, ['jpg', 'png', 'gif'])) {
            if ($fsize >= 1000000) {
                echo "Max Image Size is 1024kb!";
            } else {
                $res_name = $_POST['res_name'];
                $sql = "INSERT INTO restaurant(c_id,title,email,phone,url,o_hr,c_hr,o_days,address,image) VALUE('".$_POST['c_name']."','".$res_name."','".$_POST['email']."','".$_POST['phone']."','".$_POST['url']."','".$_POST['o_hr']."','".$_POST['c_hr']."','".$_POST['o_days']."','".$_POST['address']."','".$fnew."')";  // store the submited data ino the database :images

                $res = mysqli_query($con, $sql);
                if ($res) {
                    if (move_uploaded_file($temp, $store)) {
                        ?>
                        <script>alert('Added Restrurante Succesfully.')</script>
                        <?php
                        # echo "Image uploaded and data updated successfully!";
                    } else {
                        echo "Failed to move uploaded file.";
                        echo "Check the directory permissions and ownership.";
                    }
                } else {
                    echo "Failed to update the database.";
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
    width: 1100px;
   height:800px;
    margin:auto;
    margin-top:-30px;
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
<section>    <br> <br>
<div class="cont">
   <h3 style="text-align:center; background:purple; color:white; padding:1%;">Add Restaurant</h3><br><br>
   <?php $ssql ="select * from restaurant where rs_id='$_GET[res_upd]'";
	  $res=mysqli_query($con, $ssql); 
	  $row=mysqli_fetch_array($res);?>
            <form action="" method="post" enctype="multipart/form-data">
                 <div class="row">
                     <div class="form-group col-md-6">
                     <label class="control-label">Restaurant Name</label>
                     <input type="text" name="res_name" value="<?php echo $row['title'];  ?>" class="form-control" placeholder="John doe">
                     </div>
                     <div class="form-group col-md-6">
                         <label for="exampleInputEmail1">Bussiness E-mail</label>
                         <input type="text" name="email" value="<?php echo $row['email'];  ?>" class="form-control form-control-danger" placeholder="example@gmail.com">
                     </div>
                     <div class="form-group col-sm-6">
                         <label for="exampleInputEmail1">Phone</label>
                         <input class="form-control" type="text" name="phone" id="example-tel-input-3"  value="<?php  echo $row['phone'];  ?>">
                     </div>
                     <div class="form-group col-sm-6">
                     
                     <label class="control-label">website URL</label>
                     <input type="text" name="url" class="form-control form-control-danger" value="<?php echo $row['url'];  ?>" placeholder="http://example.com">
                     </div>
                      <div class="col-md-6">
                          <div class="form-group">
                              <label class="control-label">Open Hours</label>
                              <select name="o_hr" class="form-control custom-select" data-placeholder="Choose a Category">
                                  <option>--Select your Hours--</option>
                                  <option value="6am">6am</option>
                                  <option value="7am">7am</option>
                                  <option value="8am">8am</option>
                                  <option value="9am">9am</option>
                                  <option value="10am">10am</option>
                                  <option value="11am">11am</option>
                              </select>
                          </div>
                        </div>
                    <div class="col-md-6">
                     <div class="form-group">
                         <label class="control-label">Close Hours</label>
                         <select name="c_hr" class="form-control custom-select" data-placeholder="Choose a Category">
                             <option>--Select your Hours--</option>
                             <option value="3pm">3pm</option>
                             <option value="4pm">4pm</option>
                             <option value="5pm">5pm</option>
                             <option value="6pm">6pm</option>
                             <option value="7pm">7pm</option>
                             <option value="8pm">8pm</option>
                         </select>
                     </div>
                     </div>
                     <div class="form-group">
                     <div class="col-md-6">
                     <label class="control-label">Open Days</label>
                     <select name="o_days" class="form-control custom-select" data-placeholder="Choose a Category" tabindex="1">
                         <option>--Select your Days--</option>
                         <option value="mon-tue">mon-tue</option>
                         <option value="mon-wed">mon-wed</option>
                         <option value="mon-thu">mon-thu</option>
                         <option value="mon-fri">mon-fri</option>
                         <option value="mon-sat">mon-sat</option>
                         <option value="24hr-x7">24hr-x7</option>
                     </select>
                 </div>
             </div>
             <div class="col-md-6">
                 <div class="form-group has-danger">
                     <label class="control-label">Image</label>
                     <input type="file" name="file" id="lastName" class="form-control form-control-danger" placeholder="12n">
                 </div>
             </div>
             <div class="col-md-12">
                 <div class="form-group">
                     <label class="control-label">Select Category</label>
                     <select name="c_name" class="form-control custom-select" data-placeholder="Choose a Category" tabindex="1">
                         <option>--Select Category--</option>
                            <?php $ssql ="select * from res_category";
				  			$res=mysqli_query($con, $ssql); 
				  			while($rows=mysqli_fetch_array($res))  
				  			{
                                 echo' <option value="'.$rows['c_id'].'">'.$rows['c_name'].'</option>';;
				  			}  
                           
				  			?>
                                          </select>
                                      </div>
                                  </div>
                                  <h3 class="box-title m-t-40">Restaurant Address</h3>
                                  <div class="row">
                                  <div class="col-md-12 ">
                                      <div class="form-group">
                                          <textarea name="address" type="text" style="height:100px;" class="form-control"> <?php echo $row['address']; ?> </textarea>
                                      </div>
                                  </div>
                              </div>
                      <div class="form-group col-sm-12">
                      <input type="submit" name="submit" class="btn btn-primary" value="Save">
                              <a href="all_res.php" class="btn btn-inverse">Cancel</a>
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