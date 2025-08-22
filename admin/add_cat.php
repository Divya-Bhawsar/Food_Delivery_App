<?php
include('config/cont.php'); 
include('menu.php');
if(isset($_POST['submit'] ))
{
    $mql = "INSERT INTO res_category(c_name) VALUES('".$_POST['c_name']."')";
	mysqli_query($con, $mql);
}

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
     height: 300px;
     overflow:auto;
    }
        .wrappe{

background-color:#f1f2fc ;
    padding:1%;
    width: 85%;
    margin: 0 auto;
    border: 1px solid black;
        }
        .alag
        {
            background:white;
            padding:2%;
        }
        .btn-inverse {
  background-color: black;
  color:white;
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
   <div class="hed">   <p>Add Category </p></div>

<?php
if(isset($_SESSION['add']))
{
    echo $_SESSION['add'];
    unset($_SESSION['add']);
}
if(isset($_SESSION['delete']))
{
    echo $_SESSION['delete'];
    unset($_SESSION['delete']);
}
if(isset($_SESSION['update']))
{
    echo $_SESSION['update'];
    unset($_SESSION['update']);
}
?>
<br />
<div class="alag">
<form action='' method='post'>
                                    <div class="form-body">
                                    <hr>
                                        <div class="row p-t-20">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Category</label><br />
                                                    <input type="text" name="c_name" class="form-control">
                                                </div>
                                            </div>

<br><br>
                                        </div>
                                        <div class="form-actions">
                                            <input type="submit" name="submit" class="btn btn-primary" value="Save">
                                            <a href="add_category.php" class="btn btn-inverse">Cancel</a>
                                        </div>
                                </form>
                                <br><br>
</div></div>
<br><br>
                                <div class="col-12">
                                <h4 class="card-title">Listed Categories</h4>
<div class="scroll">
      <table class="table  table-striped ">
      <thead class="thead-dark">
        <tr style="background:black; color:white">
        <th>ID</th>
                                            <th>Category Name</th>
                                            <th>Date</th>

                                            <th>Action</th>

        </tr>
        </thead>
        <tbody>
        <?php
        $sql="SELECT * FROM `res_category` order by c_id desc";
        $res=mysqli_query($con,$sql);
        if($res==TRUE)
        {
            $count=mysqli_num_rows($res);
            if($count>0)
            {
                while($rows=mysqli_fetch_assoc($res))
                {
                    $id=$rows['c_id'];
                    $c_name=$rows['c_name'];
                    $date=$rows['date'];
                    
                    

                    ?>

<tr>
        
            <td><?php echo $id ?></td>
            <td><?php echo $c_name ?></td>
            <td><?php echo $date ?></td>
            <td>
            <a href="<?php echo SITEURL; ?>admin/update_cat.php?cat_upd=<?php echo $id; ?>" class="btn btn-info " >
          <span class="glyphicon glyphicon-edit"></span>
        </a> &nbsp;&nbsp;
        <a href="<?php echo SITEURL; ?>admin/delete_cat.php?cat_del=<?php echo $id; ?>" class="btn btn-danger">
          <span class="glyphicon glyphicon-trash"></span>
        </a>
         </tr>

                    <?php
                }
            }
        }
        ?>
         </tbody>
     </table>
    </div>
   </div>
</div>



    </div></div><br>
<br>
</body>
</html>
<?php
include('partials/footer.php')
    
?>