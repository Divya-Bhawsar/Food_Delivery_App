<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('menu.php');
require_once('config/cont.php');
require_once('fpdf186/fpdf.php');

// Check if order ID is provided
if (!isset($_GET['order_upd'])) {
echo "Order ID not provided.";
exit;
}

$orderId = $_GET['order_upd'];

// Fetch order details from database
$sql = "SELECT users.*, users_orders.* FROM users INNER JOIN users_orders ON users.u_id = users_orders.u_id WHERE users_orders.o_id = '$orderId'";

$res = mysqli_query($con, $sql);
if (!$res) {
    die('Query failed: ' . mysqli_error($con));
}

$rows = mysqli_fetch_array($res);

if (!$rows) {
    die('No records found for order ID: ' . $order_id);
}
// Function to generate PDF receipt
function generateReceipt($orderId) {
global $con;


// Fetch order details from the database
$sql = "SELECT users.*, users_orders.* FROM users INNER JOIN users_orders ON users.u_id=users_orders.u_id WHERE o_id='$orderId'";
$res = mysqli_query($con, $sql);

$rows = mysqli_fetch_array($res);

// Create a new PDF document
$pdf = new FPDF();
$pdf->AddPage();

// Set font
$pdf->SetFont('Arial', 'B', 16);

// Add a cell


// Add logo image
$logoPath = '../images/logo.png'; // Replace with correct path
if (file_exists($logoPath)) {
    $pdf->Image($logoPath, 10, 6, 30);
} else {
    throw new Exception("Logo image not found at: $logoPath");
}

// Add order details
$pdf->SetFont('Arial', 'B', 20);
    $pdf->Cell(0, 10, 'Order Receipt', 0, 1, 'C');
    $pdf->Ln(10);

    // Add company details
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 6, 'Wow Food', 0, 1, 'L');
   
    $pdf->Cell(0, 6, 'Indore, State ZIP', 0, 1, 'L');
    $pdf->Cell(0, 6, 'Phone: (555) 555-5555', 0, 1, 'L');
    $pdf->Ln(10);

    // Add customer details
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 6, 'Bill To:', 0, 1, 'L');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 6, $rows['username'], 0, 1, 'L');
    $pdf->Cell(0, 6, $rows['address'], 0, 1, 'L');
    $pdf->Cell(0, 6, 'Order ID: ' . $orderId, 0, 1, 'L');
    $pdf->Cell(0, 6, 'Date: ' . $rows['date'], 0, 1, 'L');
    $pdf->Ln(10);

    // Add table header
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(90, 10, 'Description', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Quantity', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Unit Price', 1, 0, 'C');
    $pdf->Cell(40, 10, 'Total', 1, 1, 'C');

    // Add table body
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(90, 10, $rows['title'], 1);
    $pdf->Cell(30, 10, $rows['quantity'], 1, 0, 'C');
    $pdf->Cell(30, 10, '$' . number_format($rows['price'], 2), 1, 0, 'C');
    $pdf->Cell(40, 10, '$' . number_format($rows['total'], 2), 1, 1, 'C');

    // Add totals
    $pdf->Ln(10);
    $pdf->Cell(120);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(30, 10, 'Subtotal:', 0, 0, 'L');
    $pdf->Cell(40, 10, '$' . number_format($rows['total'], 2), 0, 1, 'R');

    $pdf->Cell(120);
    $pdf->Cell(30, 10, 'Tax:', 0, 0, 'L');
    $tax = $rows['total'] * 0.05; // assuming 5% tax
    $pdf->Cell(40, 10, '$' . number_format($tax, 2), 0, 1, 'R');

    $pdf->Cell(120);
    $pdf->Cell(30, 10, 'Total:', 0, 0, 'L');
    $pdf->Cell(40, 10, '$' . number_format($rows['total'] + $tax, 2), 0, 1, 'R');

    // Footer
    $pdf->Ln(20);
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'Thank you for your business!', 0, 1, 'C');



// Output PDF as inline content

$filePath = 'receipts/receipt_' . $orderId . '.pdf';


$updateSql = "UPDATE users_orders SET receipt_link = '$filePath' WHERE o_id = '$orderId'" ;
$result = mysqli_query($con, $updateSql);


if ($result) {
    //echo "Receipt link updated successfully.";
} else {
   // echo "Error updating receipt link: " . mysqli_error($con);
}
$pdf->Output('F', '/Applications/XAMPP/xamppfiles/htdocs/Food_Delivery_App/admin/fpdf186/receipts/receipt_92.pdf'.$orderId.'.pdf');
return $filePath;
}
generateReceipt($orderId);
// file:///Applications/XAMPP/xamppfiles/htdocs/Food_Delivery_App/admin/fpdf186/receipts/receipt_25.pdf
// Generate receipt if not already generated


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <script language="javascript" type="text/javascript">
var popUpWin = 0;
                function popUpWindow(URLStr, left, top, width, height) {
                    if (popUpWin) {
                        if (!popUpWin.closed) popUpWin.close();
                    }
                    popUpWin = open(URLStr, 'popUpWin', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=yes,width=' + 1000 + ',height=' + 1000 + ',left=' + left + ', top=' + top + ',screenX=' + left + ',screenY=' + top + '');
                }
                </script>
    <style>
        .wrapper {
            background-color: #f1f2fc;
            padding: 1%;
            width: 80%;
            margin: 0 auto;
            border: 1px solid black;
        }
        .btn-inverse {
            background-color: black;
            color: white;
        }
        .hed {
            margin: 10px;
            padding: 6px;
            background: #1939b5;
            color: white;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="main_content">
        <div class="wrapper">
            <div class="hed">
                <p>View Order</p>
            </div>
            <br/><br/>
            <table class="table table-bordered" style="background: white; border: 2px solid black;">
                <tbody>
                <?php
    $sql="SELECT users.*, users_orders.* FROM users INNER JOIN users_orders ON users.u_id=users_orders.u_id  where o_id='".$_GET['order_upd']."'";
    $res=mysqli_query($con,$sql);
    $rows=mysqli_fetch_array($res);
    ?>
                    <tr>
                        <td><strong>Username:</strong></td>
                        <td><center><?php echo $rows['username']; ?></center></td>
                    </tr>
                    <tr>
                        <td><strong>Title:</strong></td>
                        <td><center><?php echo $rows['title']; ?></center></td>
                    </tr>
                    <tr>
                        <td><strong>Quantity:</strong></td>
                        <td><center><?php echo $rows['quantity']; ?></center></td>
                    </tr>
                    <tr>
                        <td><strong>Price:</strong></td>
                        <td><center>$<?php echo $rows['price']; ?></center></td>
                    </tr>
                    <tr>
                        <td><strong>Total Price:</strong></td>
                        <td><center>$<?php echo $rows['total']; ?></center></td>
                    </tr>
                    <tr>
                        <td><strong>Address:</strong></td>
                        <td><center><?php echo $rows['address']; ?></center></td>
                    </tr>
                    <tr>
                        <td><strong>Date:</strong></td>
                        <td><center><?php echo $rows['date']; ?></center></td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td><center>
                            <?php
                            $status = $rows['status'];
                            if ($status == "" || $status == "NULL") {
                                echo '<button type="button" class="btn btn-info"><span class="fa fa-bars" aria-hidden="true"></span> Dispatch</button>';
                            } elseif ($status == "in process") {
                                echo '<button type="button" class="btn btn-warning"><span class="fa fa-cog fa-spin" aria-hidden="true"></span> On The Way!</button>';
                            } elseif ($status == "closed") {
                                echo '<button type="button" class="btn btn-success"><span class="fa fa-check-circle" aria-hidden="true"></span> Delivered</button>';
                            } elseif ($status == "rejected") {
                                echo '<button type="button" class="btn btn-danger"><i class="fa fa-close"></i> Cancelled</button>';
                            }
                            ?>
                        </center></td>
                    </tr>
                    <tr>
                        <td><strong>Receipt Link:</strong></td>
                        <center>
                        <td style="text-align:center; text-decoration:None;">
                        <?php  if($status == "closed") {  ?> <a href="fpdf186/receipts/receipt_<?php echo $_GET['order_upd'];?>.pdf" >Check Receipt</a>
                          <?php 
                        }/*
                        else if($status== "in process" || $status=="rejected"){
                            ?>
                            <script> alert("Order Not Delivered !"); </script>
                            <?php
                        }*/

                       ?>

                        </td>

                    </center>
</td>
                    </tr>
                </tbody>
            </table>
            <br>
            <center>
            <a href="javascript:void(0);" onClick="popUpWindow('update_status.php?form_id=<?php echo htmlentities($rows['o_id']);?>');" title="Update order">
                <button type="button" class="btn btn-primary">Update Order Status</button></a>

    &nbsp; &nbsp; &nbsp;
    

                    <a href="javascript:void(0);" onClick="popUpWindow('user_profile.php?newform_id=<?php echo htmlentities($rows['o_id']);?>');" title="Update order">
                        <button type="button" class="btn btn-primary">View User Detials</button> </a>
                        &nbsp; &nbsp; &nbsp;   <a href="all_order.php" class="btn btn-inverse">Cancel</a>
</center>
    </div>
</div>
<br>
<br>
</body>
</html>
<?php
include('partials/footer.php');
?>