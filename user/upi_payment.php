<?php
session_start();

if (!isset($_SESSION['upi_amount'])) {
    header("Location: home.php");
    exit();
}

$amount = $_SESSION['upi_amount'];
$upi_id = "yourupiid@upi";  // ✅ Apna UPI ID yahan likho
$note = "Order Payment";  // ✅ Payment ka reason

$upi_link = "upi://pay?pa=$upi_id&pn=Your+Name&am=$amount&cu=INR";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPI Payment</title>
    <script>
        window.onload = function () {
            window.location.href = "<?php echo $upi_link; ?>"; // ✅ UPI App direct open karega
        };
    </script>
</head>
<body>
    <h2>Redirecting to UPI Payment...</h2>
    <p>If you are not redirected, <a href="<?php echo $upi_link; ?>">click here</a> to pay.</p>
</body>
</html>

