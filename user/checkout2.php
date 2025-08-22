<?php 
include "../connection.php";
include "user_navbar.php";
session_start();

if (empty($_SESSION["user_id"])) {
    header('location:../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;
    if ($quantity <= 0) {
        $_SESSION['message'] = 'Invalid quantity!';
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit();
    }
    
    $stmt = $con->prepare("SELECT * FROM `order` WHERE id = ?");
    if (!$stmt) {
        $_SESSION['message'] = 'Failed to prepare statement!';
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit();
    }
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $_SESSION['message'] = 'Order not found!';
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit();
    }
    
    $res = $result->fetch_assoc();
    $price = $res['price'];
    $title = $res['title'];
    $user_id = $_SESSION["user_id"];
    
    $item_total = $price * $quantity;
    
    $stmt = $con->prepare("INSERT INTO `users_orders` (u_id, title, quantity, price, total) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        $_SESSION['message'] = 'Failed to prepare insert statement!';
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit();
    }
    $stmt->bind_param("isiii", $user_id, $title, $quantity, $price, $item_total);
    if ($stmt->execute()) {
        $_SESSION['sus'] = "<div style='padding:1.5%;background:rgb(2, 184, 33);color:white; font-size:20px; font-weight:bold;'><b style='color:black;'>Thank you...</b> Your order has been placed !</div>";
        header("Location: profile.php");
        exit();
    } else {
        $_SESSION['message'] = 'Failed to place order. Please try again.';
        header("Location: home.php");
        exit();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Website</title>
    <link rel="stylesheet" href="path/to/bootstrap.min.css">
    <script>
        function updateTotal() {
            var price = parseFloat(document.getElementById("price").innerText);
            var quantity = parseInt(document.getElementsByName("quantity")[0].value);
            var total = price * quantity;
            document.getElementById("total").innerText = "$" + total.toFixed(2);
        }
    </script>
</head>
<body>
<div class="container mt-3">
    <form action="" method="post">
        <div class="widget clearfix">
            <div class="widget-body">
                <h4><b>Cart Summary</b></h4>
                <br>
                <table class="table">
                    <tbody>
                        <?php
                        $stmt = $con->prepare("SELECT * FROM `order` WHERE id = ?");
                        $stmt->bind_param("i", $_GET['id']);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $res = $result->fetch_assoc();
                        $stmt->close();
                        ?>
                        <tr>
                            <td>Quantity</td>
                            <td>
                                <input class="form-control b-r-0" type="number" name="quantity" value="1" min="1" size="2" oninput="updateTotal()" />
                            </td>
                        </tr>
                        <tr>
                            <td>Dish Price</td>
                            <td id="price"><?php echo htmlspecialchars($res['price']); ?></td>
                        </tr>
                        <tr>
                            <td>Delivery Charges</td>
                            <td>Free</td>
                        </tr>
                        <tr>
                            <td class="text-color"><strong>Total</strong></td>
                            <td class="text-color"><strong id="total"><?php echo htmlspecialchars("$" . $res['price']); ?></strong></td>
                        </tr>
                    </tbody>
                </table>

                <!-- ✅ UPI QR CODE IMAGE -->
                <div class="text-center mt-4">
                    <h5>Scan to Pay</h5>
                    <img src="../res_img/QR_code_for_mobile_English_Wikipedia.svg" alt="UPI QR Code" width="250">
                </div>

                <div class="payment-option">
                    <ul class="list-unstyled">
                        <li>
                            <label class="custom-control custom-radio mb-3">
                                <input name="mod" id="radioStacked1" checked value="COD" type="radio" class="custom-control-input">
                                <span class="custom-control-description">Cash on Delivery</span>
                            </label>
                        </li>
                        <li>
                            <label class="custom-control custom-radio mb-3">
                                <input name="mod" type="radio" value="paypal"  class="custom-control-input">
                                <span class="custom-control-description">Paypal <img src="../images/paypal.png" alt="Paypal" width="90"></span>
                            </label>
                        </li>
                    </ul>
                    <p class="text-center">
                        <input type="submit" onclick="return confirm('Do you want to confirm the order?');" name="submit" class="btn btn-success btn-block" value="Order Now">
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
<br><br>
<?php include "footer.php"; ?>
<script src="path/to/bootstrap.min.js"></script>
</body>
</html>
