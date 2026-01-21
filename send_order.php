<?php
session_start();
include 'food_database.php'; // Include the database connection

// Calculate total price for display
$total_price = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $cart_item) {
        $total_price += $cart_item['price'] * $cart_item['quantity'];
    }
}

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        $table_id = $_SESSION['table_id'] ?? null;
        $user_id = $_SESSION['user_id'] ?? null;
        $status = 'Pending';
        $order_date = date('Y-m-d H:i:s');

        // Insert each cart item directly into orders table
        $insert_success = true;
        foreach ($_SESSION['cart'] as $cart_item) {
            $item_name = isset($cart_item['name']) && !empty(trim($cart_item['name'])) ? trim($cart_item['name']) : 'Unknown Item';
            $quantity = intval($cart_item['quantity'] ?? 1);
            $price = floatval($cart_item['price'] ?? 0);
            $addons = json_encode($cart_item['addons'] ?? []);
            $comment = strval($cart_item['comment'] ?? '');
            $order_type = strval($cart_item['order_type'] ?? 'Eat Here');
            $total_price_item = floatval($price * $quantity);

            $stmt = $conn->prepare("INSERT INTO orders (user_id, item_name, quantity, price, addons, comment, total_price, status, order_type, created_at, table_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("isidssdsssi", $user_id, $item_name, $quantity, $price, $addons, $comment, $total_price_item, $status, $order_type, $order_date, $table_id);
                if ($stmt->execute()) {
                    $stmt->close();
                } else {
                    $insert_success = false;
                    error_log("Error inserting order: " . $stmt->error);
                    $error_message = "Database error: " . $stmt->error;
                    $stmt->close();
                    break;
                }
            } else {
                $insert_success = false;
                error_log("Error preparing order statement: " . $conn->error);
                $error_message = "Prepare error: " . $conn->error;
                break;
            }
        }

        if ($insert_success) {
            // Clear the cart
            unset($_SESSION['cart']);
            $success_message = "Order placed successfully! Admin and counter notified.";
        } else {
            if (!isset($error_message)) {
                $error_message = "Failed to add items to order. Please try again.";
            }
        }
    } else {
        $error_message = "Your cart is empty.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center">Send Order</h1>

    <!-- Debug: Display cart contents -->
    <?php if (isset($_GET['debug'])): ?>
        <div class="alert alert-info">
            <strong>Debug - Cart Contents:</strong>
            <pre><?php print_r($_SESSION['cart']); ?></pre>
        </div>
    <?php endif; ?>

    <!-- Success or Error Message -->
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success text-center">
            <?php echo htmlspecialchars($success_message); ?>
        </div>
        <a href="menu.php" class="btn btn-primary d-block mx-auto mt-4" style="max-width: 200px;">Back to Menu</a>
    <?php elseif (isset($error_message)): ?>
        <div class="alert alert-danger text-center">
            <?php echo htmlspecialchars($error_message); ?>
        </div>
        <a href="menu.php" class="btn btn-secondary d-block mx-auto mt-4" style="max-width: 200px;">Back to Menu</a>
    <?php else: ?>
        <form method="POST" action="">
            <div class="card mt-4">
                <div class="card-header text-center">
                    <h3>Your Order</h3>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                        <ul class="list-group">
                            <?php foreach ($_SESSION['cart'] as $cart_item): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><?php echo htmlspecialchars($cart_item['name']); ?></span>
                                    <span>x<?php echo $cart_item['quantity']; ?></span>
                                    <span>$<?php echo number_format($cart_item['price'] * $cart_item['quantity'], 2); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="mt-3">
                            <h4 class="text-center">Total Price: $<?php echo number_format($total_price ?? 0, 2); ?></h4>
                        </div>
                    <?php else: ?>
                        <p class="text-center">Your cart is empty.</p>
                    <?php endif; ?>
                </div>
                <div class="card-footer text-center">
                    <button type="submit" class="btn btn-success">Send Order</button>
                    <a href="menu.php" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
