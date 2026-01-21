<?php
session_start();
include 'food_database.php';

// Handle order completion
if (isset($_POST['complete_order'])) {
    $order_id = $_POST['order_id'];

    // Fetch order details from the `orders` table
    $fetch_stmt = $conn->prepare("SELECT id, table_id, total_price, order_type, created_at FROM orders WHERE id = ?");
    $fetch_stmt->bind_param("i", $order_id);
    $fetch_stmt->execute();
    $order_result = $fetch_stmt->get_result();

    if ($order_result->num_rows > 0) {
        $order = $order_result->fetch_assoc();

        // Fetch items from the `order_items` table for this order
        $item_stmt = $conn->prepare("SELECT item_name, addons, quantity, price FROM order_items WHERE order_id = ?");
        $item_stmt->bind_param("i", $order_id);
        $item_stmt->execute();
        $item_result = $item_stmt->get_result();

        // Store item names and addons in arrays
        $item_names = [];
        $addons = [];
        while ($item = $item_result->fetch_assoc()) {
            $item_names[] = $item['item_name']; // Store item name
            $addons[] = $item['addons']; // Store add-ons
        }

        // Convert item names and add-ons to JSON
        $item_names_json = json_encode($item_names);
        $addons_json = json_encode($addons);

        // Insert the order details into the `counter` table
        $insert_stmt = $conn->prepare("INSERT INTO counter (order_id, item_names, addons, table_id, total_price, order_type, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insert_stmt->bind_param(
            "issdsss", 
            $order['id'], $item_names_json, $addons_json, 
            $order['table_id'], $order['total_price'], 
            $order['order_type'], $order['created_at']
        );

        // Execute the insertion into the `counter` table
        if ($insert_stmt->execute()) {
            // After successful insert into the `counter` table, update the `orders` table status to 'Completed'
            $update_stmt = $conn->prepare("UPDATE orders SET status = 'Completed' WHERE id = ?");
            $update_stmt->bind_param("i", $order_id);
            if ($update_stmt->execute()) {
                // After successful update, delete the order from `orders` table
                $delete_stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
                $delete_stmt->bind_param("i", $order_id);
                if ($delete_stmt->execute()) {
                    $success_message = "Order completed and moved to the counter!";
                } else {
                    $error_message = "Error deleting the order from the orders table.";
                }
            } else {
                $error_message = "Error updating the order status to 'Completed'.";
            }
        } else {
            $error_message = "Error moving order to the counter: " . $insert_stmt->error;
        }
    } else {
        $error_message = "Order not found.";
    }
}

// Fetch orders that are not completed to display on the page
$stmt = $conn->prepare("SELECT * FROM orders WHERE status != 'Completed'");
$stmt->execute();
$orders_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Orders</h1>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php elseif (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php while ($order = $orders_result->fetch_assoc()): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Order ID: <?php echo $order['id']; ?> | Status: <?php echo htmlspecialchars($order['status']); ?></h5>
                    <p><strong>Table ID:</strong> <?php echo htmlspecialchars($order['table_id']); ?></p>
                    <p><strong>Total Price:</strong> $<?php echo number_format($order['total_price'], 2); ?></p>
                    <p><strong>Order Type:</strong> <?php echo htmlspecialchars($order['order_type']); ?></p>
                    <p><strong>Order Date:</strong> <?php echo date("Y-m-d H:i:s", strtotime($order['created_at'])); ?></p>

                    <h6>Items:</h6>
                    <?php
                    $order_id = $order['id'];
                    $item_stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
                    $item_stmt->bind_param("i", $order_id);
                    $item_stmt->execute();
                    $items_result = $item_stmt->get_result();

                    while ($item = $items_result->fetch_assoc()):
                    ?>
                        <p>Item: <?php echo htmlspecialchars($item['item_name']); ?> | Quantity: <?php echo $item['quantity']; ?> | Price: $<?php echo number_format($item['price'], 2); ?> | Add-ons: <?php echo htmlspecialchars($item['addons']); ?> | Comment: <?php echo htmlspecialchars($item['comment']); ?></p>
                    <?php endwhile; ?>

                    <!-- Complete Order Button -->
                    <form method="POST">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <button type="submit" name="complete_order" class="btn btn-success">Complete Order</button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>

        <!-- Button to go back to admin.php -->
        <div class="text-center mt-4">
            <a href="admin.php" class="btn btn-primary">Back to Admin</a>
        </div>
    </div>
</body>
</html>
                        