<?php
session_start();

// Debugging function to log messages
function debug_log($message) {
    error_log($message);
}
 if (!empty($_GET["action"])) {
    // Database connection (assuming $db is already defined)
    $productId = isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '';
    $quantity = isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : '';

    // Debugging: Log the received inputs
    debug_log("Action: " . $_GET["action"]);
    debug_log("Product ID: " . var_export($productId, true));
    debug_log("Quantity: " . var_export($quantity, true));


    if ($productId === null) {
        debug_log('Invalid product ID');
        exit('Invalid product ID');
    }
    switch ($_GET["action"]) {
        case "add":
            if ($quantity > 0) {
                $stmt = $con->prepare("SELECT * FROM `dishes` WHERE d_id = ?");
                if ($stmt) {
                    $stmt->bind_param('i', $productId);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result) {
                        $productDetails = $result->fetch_object();
                        if ($productDetails) {
                            $itemArray = array(
                                $productDetails->d_id => array(
                                    'title' => $productDetails->title,
                                    'd_id' => $productDetails->d_id,
                                    'quantity' => $quantity,
                                    'price' => $productDetails->price
                                )
                            );

                            if (!empty($_SESSION["cart_item"])) {
                                if (array_key_exists($productDetails->d_id, $_SESSION["cart_item"])) {
                                    $_SESSION["cart_item"][$productDetails->d_id]["quantity"] += $quantity;
                                } else {
                                    $_SESSION["cart_item"] += $itemArray;
                                }
                            } else {
                                $_SESSION["cart_item"] = $itemArray;
                            }
                        } else {
                            debug_log('Product not found');
                            exit('Product not found');
                        }
                    } else {
                        debug_log('Failed to fetch product details');
                        exit('Failed to fetch product details');
                    }
                    $stmt->close();
                } else {
                    debug_log('Failed to prepare statement');
                    exit('Failed to prepare statement');
                }
            } else {
                debug_log('Quantity must be greater than zero');
                exit('Quantity must be greater than zero');
            }
            break;

        case "remove":
            if (!empty($_SESSION["cart_item"])) {
                foreach ($_SESSION["cart_item"] as $k => $v) {
                    if ($productId == $v['d_id']) {
                        unset($_SESSION["cart_item"][$k]);
                    }
                }
                if (empty($_SESSION["cart_item"])) {
                    unset($_SESSION["cart_item"]);
                }
            }
            break;

        case "empty":
            unset($_SESSION["cart_item"]);
            break;

        case "check":
            header("location: checkout.php");
            exit();
            break;

        default:
            debug_log('Invalid action');
            exit('Invalid action');
    }
}
?>
