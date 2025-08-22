<?php
include('menu.php');
include('config/cont.php');
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<script language="javascript" type="text/javascript">
function f2()
{
    window.close();
}
function f3() 
{
    window.print();
}
</script> 
 <style>
table
 {
  width: 650px;
  border-collapse: collapse;
  margin: auto;
  margin-top: 50px;
}
 tr:nth-of-type(odd) 
 {
    background: #eee;
}
 th 
 {
     background: #004684;
     color: white;
     font-weight: bold;
 }
td,th 
{
  padding: 10px;
  border: 1px solid #ccc;
  text-align: left;
  font-size: 14px;
 }
 </style>
</head>
<body>
<div style="margin-left:50px;">
     <form name="updateticket" id="updatecomplaint" method="post">
        <table border="0" cellspacing="0" cellpadding="0">
        <?php 
           $ret1=mysqli_query($con,"select * FROM users_orders where o_id='".$_GET['newform_id']."'");
           $ro=mysqli_fetch_array($ret1);
           $ret2=mysqli_query($con,"select * FROM users where u_id='".$ro['u_id']."'");
           while($row=mysqli_fetch_array($ret2))
          {
       ?>
           <tr>
            <td colspan="2"><h3 style="font-weight:bold; color:blue;
            "><?php echo $row['f_name'];?>'s Profile</h3></td>
           </tr>
           <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            </tr>
            <tr height="50">
             <td><b>Reg Date:</b></td>
                <td><?php echo htmlentities($row['date']); ?></td>
            </tr>
              <tr height="50">
              <td><b>First Name:</b></td>
              <td><?php echo htmlentities($row['f_name']); ?></td>
              </tr>
              <tr height="50">
                 <td><b>Last Name:</b></td>
                 <td><?php echo htmlentities($row['l_name']); ?></td>
              </tr>
             <tr height="50">
                 <td><b>User Email:</b></td>
                 <td><?php echo htmlentities($row['email']); ?></td>
             </tr>
             <tr height="50">
                 <td><b>User Phone:</b></td>
                 <td><?php echo htmlentities($row['phone']); ?></td>
             </tr>
             <tr height="50">
                 <td><b>Status:</b></td>
               <td><?php 
                if($row['status']==1)
                 {
                     echo "<div class='btn btn-primary'>Active</div>";
                 } 
                 else
                 {
                    echo "<div class='btn btn-danger'>Block</div>";
                 }
               ?></td>
             </tr>
          <tr>
            <td colspan="2">
                <input name="Submit2" type="submit" class="btn btn-danger" value="Close this window " onClick="return f2();" style="cursor: pointer;" />
            </td>
         </tr>
        <?php 
        } 
    ?>
     </table>
   </form>
</div>
<br><br>
</body>
</html>
<?php
include('partials/footer.php')
?>