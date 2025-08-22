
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
     height: 400px;
     overflow:auto;
    }
.wrappe{
background-color:#f1f2fc ;
 padding:1%;
 width: 80%;
 margin: 0 auto;
 border: 1px solid black;
}
.hed
{
margin:10px;;
padding:6px;
color:white;
background:#1939b5;
font-size:22px;
font-weight:bold;
text-align:center;
 }
</style>
</head>
<body>
<div class="main_content">
    <div class="wrappe">
        <div class="hed">
          <p style="text-align:center;">All Users </p>
       </div>
      <br/><br />
      <div class="scroll">
      <div style="width:93%; margin-left:43px;">
      
      <table class="table  table-striped ">
      <thead class="thead-dark">
        <tr style="background:black; color:white">
           <th>Username</th>
           <th>FirstName</th>
           <th>LastName</th>
           <th>Email</th>
           <th>Phone</th>
           <th>Address</th>
           <th>Reg-Date</th>
           <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql="SELECT * FROM `users` order by u_id desc ";
        $res=mysqli_query($con,$sql);
        if($res==TRUE)
        {
            $count=mysqli_num_rows($res);
            $sn=1;
            if($count>0)
            {
                while($rows=mysqli_fetch_assoc($res))
                {
                    $id=$rows['u_id'];
                    $username=$rows['username'];
                    $f_name=$rows['f_name'];
                    $l_name=$rows['l_name'];
                    $email=$rows['email'];
                    $phone=$rows['phone'];
                    $address=$rows['address'];
                    $date=$rows['date'];
                ?>
            <tr>
               <td><?php echo $username ?></td>
               <td><?php echo $f_name ?></td>
               <td><?php echo $l_name ?></td>
               <td><?php echo $email ?></td>
               <td><?php echo $phone ?></td>
               <td><?php echo $address ?></td>
               <td><?php echo $date ?></td>
               <td>
              <a href="<?php echo SITEURL; ?>admin/update_user.php?user_upd=<?php echo $id; ?>" class="btn btn-info " >
              <span class="glyphicon glyphicon-edit"></span>
              </a> &nbsp;&nbsp;
              <a href="<?php echo SITEURL; ?>admin/delete_user.php?user_del=<?php echo $id; ?>" class="btn btn-danger">
              <span class="glyphicon glyphicon-trash"></span>
               </a>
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