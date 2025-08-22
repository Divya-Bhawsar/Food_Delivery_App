<?php
include('menu.php');
include('config/cont.php');
session_start();

  if(isset($_POST['update']))
  {
$form_id=$_GET['form_id'];
$status=$_POST['status'];
$remark=$_POST['remark'];
$query=mysqli_query($con,"insert into remark(frm_id,status,remark) values('$form_id','$status','$remark')");
$sql=mysqli_query($con,"update users_orders set status='$status' where o_id='$form_id'");
echo "<script>alert('Form Details Updated Successfully');</script>";
  }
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
color: white;
background: #004684;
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
            <tr>
                <td><b>Form Number</b></td>
                <td><?php echo htmlentities($_GET['form_id']); ?></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td><b>Status</b></td>
                <td><select name="status" required="required">
                        <option value="">Select Status</option>
                        <option value="in process">On the way</option>
                        <option value="closed">Delivered</option>
                        <option value="rejected">Cancelled</option>
                    </select></td>
            </tr>
            <tr>
                <td><b>Message</b></td>
                <td><textarea name="remark" cols="50" rows="10" required="required"></textarea></td>
            </tr>
            <tr>
                <td><b>Action</b></td>
                <td><input type="submit" name="update" class="btn btn-primary" value="Submit">
           
                    <input name="Submit2" type="submit" class="btn btn-danger" value="Close this window " onClick="return f2();" style="cursor: pointer;" />
                </td>
            </tr>
        </table>
    </form>
  </div>
<br><br>
</body>
</html>
<?php
include('partials/footer.php')
 ?>