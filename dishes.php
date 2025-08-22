<?php 
include "connection.php";
include_once 'action.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Important to make website responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Website</title>
    
<style>
.menu-widget 
{
  padding: 20px;
  width:900px;
  height:10%;
}
.menu-widget .food-item:first-of-type 
{
  border-bottom: none;
}
.menu-widget .food-item:first-of-type
 {
  border-top: 1px solid #eaebeb;
}
.menu-widget .food-item:last-of-type 
{
  border-bottom: transparent;
}
.menu-widget .food-item.white
 {
  background-color: #fff;
  float: left;
}
.menu-widget .food-item .rest-descr  
{
  padding-left: 115px;
  padding-top: 0;
  margin-left:20px;
}
.menu-widget .food-item .rest-descr h4 a
 {
  color: #25282b;
  font-size: 18px;
  font-weight: 600;
  margin-left:20px;
}
.menu-widget .food-item .item-cart-info 
{
  padding-top: 20px;
}
.menu-widget.foot-item .rest-logo 
{
    float: left;
  width: 170px;
  height: auto;
  border: 1px solid #eaebeb;
  border-radius: 2px;
  margin-left: 10px;
  overflow: hidden;
}
.menu-widget .food-item .price 
{
  font-weight: 600;
  color: #000;
  position: relative;
  
}
.order-row .form-control 
{
  border-radius: 0;
}
.order-row .title-row 
{
  margin-bottom: 10px;
}
order-row .title-row a i 
{
  margin-top: 7px;
}
.order-row 
{
  border-bottom: 1px solid #eaebeb;
}
.order-row:last-of-type 
{
  border-bottom: none;
}

.right-like-part.pull-right {
    background-color: #fff;
    border: 0;
    border-top: 1px solid #eaebeb;
    padding: 10px;
  }
  .food-item-wrap .price-btn-block 
  {
    text-align: center;
  }
  .food-item-wrap .price-btn-block .price 
  {
    margin-bottom: 15px;
    display: block;
  }
  .food-item-wrap .price-btn-block .btn 
  {
    float: none;
  }
.menu-widget .widget-heading
 {
  border-bottom: none;
  color:red;
  font-size:20px;
}
.widget 
{
  border: 1px solid #eaebeb;
  background:#f1f2fc;;
  border-radius: 2px;
  position: relative;
}
.widget-body 
{
  padding: 20px;
}
.up
{   
   margin-top:-20px;
}
.profile-img 
{
  width: 100%;
} 
</style>
</head>
<body>
    <?php include "navbar.php"?>
      <?php $ress= mysqli_query($con,"select * from restaurant where rs_id='$_GET[res_id]'");
			 $rows=mysqli_fetch_array($ress);
		?>
<section class="inner-page-hero bg-image" data-image-src="images/img/restrrr.png">
 <div class="profile"  style="background:orange; margin-top:-100px; ">
     <div class="container">
         <div class="row">
            <div class="col-xs-10 col-sm-12  col-md-4 col-lg-4 profile-img">
               <h1>   <?php echo '<img class="img profile-img" height=120px  width=400px src="res_img/'.$rows['image'].'" alt="Restaurant logo" style="width:250px;">'; ?></h1>   
            </div>
            <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8 profile-desc">
                <div class="pull-left right-text white-txt">
                 <h2 style=" text-decoration:none;"><a href="#" style="color:blue;"><?php echo $rows['title']; ?></a></h2>
                 <p><?php echo $rows['address']; ?></p>
            </div>
        </div>
    </div>
</div>       
</div>
</section>
  <div class="col-xs-12 col-sm-4 col-md-4 col-lg-3">
    <div class="widget widget-cart">
    <h1 class="widget-title text-dark" style="color:blue; text-align:center; font-weight:bold; font-size :20px;">
         Your Cart</h1>
    <div class="order-row bg-white">
        <div class="widget-body">
<?php
$item_total = 0;
foreach ($_SESSION["cart_item"] as $item)  
{
?>
    <div class="title-row">
    <?php echo $item["title"]; ?>&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;<a href="dishes.php?res_id=<?php echo $_GET['res_id']; ?>&action=remove&id=<?php echo $item["d_id"]; ?>">
          <span class="glyphicon glyphicon-trash" ></span>
        <i class="fa fa-trash pull-right"></i></a>
</div>
<div class="form-group row no-gutter">
    <div class="col-xs-8">
        <input type="text" class="form-control b-r-0" value=<?php echo "$".$item["price"]; ?> readonly id="exampleSelect1">
    </div>
    <div class="col-xs-4">
        <input class="form-control" type="text" readonly value='<?php echo $item["quantity"]; ?>' id="example-number-input">
    </div>
</div>
<?php
$item_total += ($item["price"]*$item["quantity"]); 
}
?>
</div>
</div>
<p><b>--------------------------------------------------</b></p>

                     <div class="widget-body">
                       
                            <div class="price-wrap text-xs-center">
                                
                                <p>TOTAL</p>
                                <h3 class="value"><strong><?php echo "$".$item_total; ?></strong></h3>
                                <p>Free Delivery!</p>
                                <?php
                                        if($item_total==0){
                                        ?>
                                <a href="checkout.php?res_id=<?php echo $_GET['res_id'];?>&action=disabled" class="btn btn-danger btn-lg active">Checkout</a>
                                <?php
                                        }
                                        else{   
                                        ?>
                                <a href="login.php?res_id=<?php echo $_GET['res_id'];?>&action=check" class="btn btn-success btn-lg active">Checkout</a>
                                <?php   
                                        }
                                        ?>
                            </div>
                        </div>
                                    </div>
                                    </div> 
                                    <div class="col-md-8">              
                <div class="menu-widget" id="2">
                        <div class="widget-heading">
                        <h2 class="widget-title text-dark" style="color:blue; font-size:25px; font-weight:bold; padding:0%;margin-top:-20px;">
                                MENU <a class="btn btn-link pull-right" data-toggle="collapse" href="#popular2" aria-expanded="true">
                                    <i class="fa fa-angle-right pull-right"></i>
                                    <i class="fa fa-angle-down pull-right"></i>
                                </a>
                                    </h2>
                        </div>
                        <div class="collapse in" id="popular2">
                            <?php  
									$stmt = $con->prepare("SELECT * from `dishes` where rs_id='$_GET[res_id]'");
									$stmt->execute();
									$products = $stmt->get_result();
									if (!empty($products)) 
									{
									foreach($products as $product)
										{		 
											 ?>
                        <div class="food-item">
                                <div class="row" style="background:#f1f2fc;; padding:2%;">
                                    <div class="ccol-xs-12 col-sm-12 col-lg-8">
                                        <form method="post" action='dishes.php?res_id=<?php echo $_GET['res_id'];?>&action=add&id=<?php echo $product['d_id']; ?>'>
                                            <div class="rest-logo pull-left">
                                                <a class="restaurant-logo pull-left" href="#" ><?php echo '<img class="img profile-img" height=80  width=200 src="dishes/'.$product['img'].'" alt="Food logo" style="width:170px;">';  ?></a>
                                            </div>
                                            <div class="rest-descr">
                                                <h4><a href="#"><?php echo $product['title']; ?></a></h4>
                                                <p style=" margin-left:20px;"> <?php echo $product['slogan']; ?></p>
                                            </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-lg-3 pull-right item-cart-info">
                                        <span class="price pull-left">$<?php echo $product['price']; ?></span>
                                        <input class="b-r-0" type="text" name="quantity" style="margin-left:30px;" value="1" size="2" />
                                        <input type="submit" class="btn theme-btn" style="margin-left:40px; background:green; color:white;" value="Add To Cart" name="submit" />
                                    </div>
                                    </form>
                                        </div>
                            </div>
                            <?php
									  }
									}	
								?>
                                </div>
                </div>                        
<br><br><br><br>
<div style="margin-left:-380px;">
<?php include "footer.php" ?>
</div>                         
</body> 
</html>
            