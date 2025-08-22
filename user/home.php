<?php
include "user_navbar.php";
include "../connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Important to make website responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Website</title>

    <!-- Link our CSS file -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="path/to/bootstrap.min.css">
    <style>
        .hero {
            margin-top: -20px;
            background-image: url(../images/pimg.jpg);
            width: 100%;
            height: 450px;
            background-color: rgb(187, 196, 205);
        }

        .food-menu {
            background: red;
        }

    
        .food-price {
            color: red;
            font-size: 20px;
            font-weight: bold;
        }

        .order {
            color: red;
            font-size: 20px;
            font-weight: bold;
        }

        .food-item-wrap {
            border: 1px solid #eaebeb;
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 30px;
            background: #fafaf8;
        }

        .food {
            border: 1px solid #eaebeb;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
            background: white;
            width:600px;
            height: 43%;
            padding:2%;
            
        }

        .food .title {
            font-size: 25px;
            color: red;
            font-weight: 900;
            
            margin-right: 40px;
            text-align: center;
            
        }

        .food-item-wrap .title {
            font-size: 20px;
            margin-bottom: 35px;
            color: red;
            line-height: 21px;
            font-weight: 900;
        }

        .food-item-wrap .price {
            font-size: 21px;
            font-weight: 700;
            color: #000;
            margin-top: 4px;
            display: inline-block;
        }

        .food-item-wrap .product-name {
            margin-bottom: 20px;
        }

        .food-item-wrap .content {
            padding: 25px 15px 35px;
        }

        .con {
            
            padding: 2%;
        }

        .price-btn-block {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-order-now {
            font-size: 18px;
            border-radius: 0;
            color: black;
        }
    </style>
</head>
<body>
    <!-- Info Section Start -->
    <section class="hero" data-image-src="images/pimg.jpg">
        <div class="hero-inner" style="margin-top:-60px;">
            <div class="container text-center hero-text font-white">
                <h1>Order Delivery & Take-Out</h1><br><br>
                <div class="steps">
                    <div class="step-item step1">
                        <h4 style="color:white;"><span style="color:white;">1.)</span> Choose Restaurant</h4>
                    </div>
                    <span class="glyphicon glyphicon-hand-right" style="font-size:40px; color:white"></span>
                    <div class="step-item step2">
                        <h4><span style="color:white;">2.)</span> Order Food</h4>
                    </div>
                    <span class="glyphicon glyphicon-hand-right" style="font-size:40px; color:white;"></span>
                    <div class="step-item step3">
                        <h4><span style="color:white;">3.)</span> Delivery or take out</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-------------Info section End ------------------>
    <br>
    <!-------------------Popular Dishes Section start------------------->
    <section class="categories">
        <div class="container">
            <div style=" color:white; background:green; padding:1px; border:1px solid #f1f2fc">
        <h2 style="text-align:center; font-size:30px; font-weight:bold; color:white;">Popular Dishes of the Month</h2>
                <p style="text-align:center;  ">Easiest way to order your favourite food among these top<b> 6 </b>dishes</p></div>
         <br><br>
            <?php 					
						$query_res= mysqli_query($con,"SELECT * from `dishes`  LIMIT 6"); 
                                while($r=mysqli_fetch_assoc($query_res))
                                {
                                    $image=$r['img'];
                                    $_SESSION['img']=$image;
                                    echo ' <div class="col-xs-12 col-sm-6 col-md-4 food-item">
                                            <div class="food-item-wrap">
                                            <div style="text-align:center;"><img class="img profile-img" height=150  width=300 src="../dishes/'.$_SESSION['img'].'" style="width:400px;"></div>
                                                <div class="content">
                                                    <div class="title">'.$r['title'].'</div>
                                                    <div class="product-name">'.$r['slogan'].'</div>
                                                    
                                                    <div class="price-btn-block"> <span class="price">$'.$r['price'].'</span>
                                                     <a href="dishes.php?res_id='.$r['rs_id'].'"  class="btn btn-success" style="float:right; font-size:18px; border-radius:0%; color:black;">Order Now</a> </div>
                                                </div>
                                                
                                            </div>
                                    </div>';                                      
                                }	
						?>

            <div class="clearfix"></div>
        </div>
    </section>
    <!-------------------Popular Dishes Section End----------------------->
    
    <!-----------------------Famous indian Dishes Start------------------------>
    <section class="categor">
        <div class="container con">
            <h2 style="text-align:center; font-size:30px; font-weight:bold; color:white; background:green; padding:1%;">Famous Dishes of India</h2>
            <br><br>
            <div class="row">
                <?php
                $res = mysqli_query($con, "SELECT * from `order` LIMIT 10");
                $s= mysqli_query($con,"SELECT * FROM `users` "); 
                $d=mysqli_fetch_assoc($s);
                $id=$d['id'];
                $counter = 0;
                while ($r = mysqli_fetch_assoc($res)) {
                    if ($counter % 2 == 0) echo '<div class="row">'; // start a new row for every 2 items
                    $image = $r['img'];
                    $_SESSION['img'] = $image;
                    echo ' 
                    <div class="col-xs-6 col-sm-6 col-md-6">
                        <div class="food">
                            <div class="text-center"><img class="img-circle profile-img" height=150 width=200 src="../images/' . $_SESSION['img'] . '" style="width:400px;"></div><br>
                            <div class="title">' . $r['title'] . '</div><br>
                            <div class="content">
                                <div class="product-name">' . $r['slogan'] . '</div><br>
                                <div class="price-btn-block">
                                    <b style="font-size:25px;"><span class="price">$' . $r['price'] . '</span></b>
                                    <a href="checkout2.php?id='.$r['id'].'"  class="btn btn-success btn-order-now">Order Now</a>
                                </div>
                            </div>
                        </div>
                    </div>';
                    if ($counter % 2 == 1) echo '</div>'; // close the row after 2 items
                    $counter++;
                }
                if ($counter % 2 != 0) echo '</div>'; // close the last row if it's not complete
                ?>
            </div>
        </div>
    </section>
<!--------------------famous Indian Section End-------------------------->
    <br>
    <br>
    <?php include "footer.php" ?>
</body>
</html>
