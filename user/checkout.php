<?php 
include "../connection.php";
include 'action.php';
include "user_navbar.php";
function function_alert()
 { 
    echo "<script>window.location.replace('profile.php');</script>"; 
} 
if(empty($_SESSION["user_id"]))
{
	header('location:../login.php');
}
else{
foreach ($_SESSION["cart"] as $item)
{
	$item_total += ($item["price"]*$item["quantity"]);
	if($_POST['submit'])
	{
		$SQL="INSERT into `users_orders`(u_id,title,quantity,price,total) values('".$_SESSION["user_id"]."','".$item["title"]."','".$item["quantity"]."','".$item["price"]."','$item_total')";
		mysqli_query($con,$SQL);
        unset($_SESSION["cart"]);
        unset($item["title"]);
        unset($item["quantity"]);
        unset($item["price"]);
		$_SESSION['sus'] = "<div style='padding:1.5%;background:rgb(2, 184, 33);color:white; font-size:20px; font-weight:bold;'><b style='color:black;'>Thank you...</b> Your order has been placed !</div>";
        function_alert();
	}
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Important to make website responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Website</title>
    </head>
    <body>
<div class="container m-t-30">
                <form action="" method="post">
                    <div class="widget clearfix">
                        <div class="widget-body">
                            <form method="post" action="#">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="cart-totals margin-b-20">
                                            <div class="cart-totals-title">
                                                <h4>Cart Summary</h4>
                                            </div>
                                            <div class="cart-totals-fields">
                                                <table class="table">
                                                    <tbody>
                                                    <tr>
                                                            <td>Cart Subtotal</td>
                                                            <td> <?php echo "$".$item_total; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Delivery Charges</td>
                                                            <td>Free</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-color"><strong>Total</strong></td>
                                                            <td class="text-color"><strong> <?php echo "$".$item_total; ?></strong></td>
                                                        </tr>
                                                    </tbody>
                                                    </table>
                                            </div>
                                        </div>
                                         <!-- ✅ UPI QR CODE IMAGE -->
                <div class="text-center mt-4">
                    <h5>Scan to Pay</h5>
                    <img src="../res_img/QR_code_for_mobile_English_Wikipedia.svg" alt="UPI QR Code" width="250">
                </div>

                                        <div class="payment-option">
                                            <ul class=" list-unstyled">
                                                <li>
                                                    <label class="custom-control custom-radio  m-b-20">
                                                        <input name="mod" id="radioStacked1" checked value="COD" type="radio" class="custom-control-input">  <span class="custom-control-description">Cash on Delivery</span>
                                                    </label>
                                                </li>
                                                <li>
                                                    <label class="custom-control custom-radio  m-b-10">
                                                        <input name="mod" type="radio" value="paypal" class="custom-control-input"> <span class="custom-control-description">Paypal <img src="../images/paypal.png" alt="" width="90"></span> </label>
                                                </li>
                                            </ul>
                                            <p class="text-xs-center"> <input type="submit" onclick="return confirm('Do you want to confirm the order?');" name="submit" class="btn btn-success btn-block" value="Order Now"> </p>
                                        </div>
                            </form>
                        </div>
                    </div>
                    </div>
               </div>
        </form>
    </div><br><br>
    <?php include "footer.php" ?>
</body>
</html>