<?php
session_start();
include 'food_database.php'; // Include the database connection

// If no order cart is found, redirect back to menu
if (!isset($_SESSION['order_cart']) || empty($_SESSION['order_cart'])) {
    header("Location: menu.php");
    exit();
}

$table_id = $_SESSION['table_id'] ?? null;
$total_price = $_SESSION['total_price'] ?? 0;

// Handle order confirmation
if (isset($_POST['confirm_order'])) {
    // Check if the table ID exists
    if (!$table_id) {
        $error_message = "Please select a table before confirming your order.";
    } else {
        // Store user info and order details
        $user_id = $_SESSION['user_id'] ?? null;
        $status = 'Pending';
        $created_at = date('Y-m-d H:i:s');

        // Insert the order into the orders table
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status, created_at, table_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("idsss", $user_id, $total_price, $status, $created_at, $table_id);
        $stmt->execute();
        $order_id = $stmt->insert_id; // Get the ID of the inserted order

        // Insert items into the order_items table
        foreach ($_SESSION['order_cart'] as $cart_item) {
            $item_name = $cart_item['name'];
            $quantity = $cart_item['quantity'];
            $price = $cart_item['price'];
            $addons = json_encode($cart_item['addons']);
            $comment = $cart_item['comment'];
            $order_type = $cart_item['order_type'];
            $total_price_item = $price * $quantity;

            $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, item_name, quantity, price, addons, comment, order_type, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $item_stmt->bind_param("isidsssd", $order_id, $item_name, $quantity, $price, $addons, $comment, $order_type, $total_price_item);
            $item_stmt->execute();
        }

        // Clear the cart and table_id session after the order is placed
        $_SESSION['order_cart'] = [];
        $_SESSION['total_price'] = 0;
        unset($_SESSION['table_id']); // Clear the table_id session

        // Redirect to menu.php for table selection
        header("Location: menu.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Review</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Review Your Order</h1>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <h3>Your Cart</h3>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Quantity</th>
                            <th>Order Type</th>
                            <th>Add-ons</th>
                            <th>Special Instructions</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($_SESSION['order_cart'])): ?>
                            <?php foreach ($_SESSION['order_cart'] as $cart_item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($cart_item['name']); ?></td>
                                    <td><?php echo $cart_item['quantity']; ?></td>
                                    <td><?php echo htmlspecialchars($cart_item['order_type']); ?></td>
                                    <td><?php echo implode(', ', $cart_item['addons']); ?></td>
                                    <td><?php echo htmlspecialchars($cart_item['comment']); ?></td>
                                    <td><?php echo number_format($cart_item['price'], 2); ?></td>
                                    <td><?php echo number_format($cart_item['price'] * $cart_item['quantity'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td colspan="6" class="text-end"><strong>Total Price</strong></td>
                                <td><strong><?php echo number_format($total_price, 2); ?></strong></td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Your cart is empty.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <form method="POST">
                    <button type="submit" name="confirm_order" class="btn btn-success">Confirm Order</button>
                    <a href="menu.php" class="btn btn-danger">Cancel and Edit Order</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
