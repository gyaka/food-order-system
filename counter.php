<?php
session_start();
include 'food_database.php';

// Fetch all orders in the 'counter' table
$stmt = $conn->prepare("SELECT * FROM counter");
$stmt->execute();
$counter_orders_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counter - Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Counter - Payment</h1>

        <?php while ($counter_order = $counter_orders_result->fetch_assoc()): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <h5>Order ID: <?php echo $counter_order['order_id']; ?> | Status: In Counter</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order Type:</strong> <?php echo htmlspecialchars($counter_order['order_type']); ?></p>
                    <p><strong>Total Price:</strong> $<?php echo number_format($counter_order['total_price'], 2); ?></p>
                    <p><strong>Order Date:</strong> <?php echo date("Y-m-d H:i:s", strtotime($counter_order['created_at'])); ?></p>
                    
                    <h6>Order Items:</h6>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Add-ons</th>
                                <th>Comment</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetch all items for this order from the order_items table
                            $order_id = $counter_order['order_id'];
                            $stmt_items = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
                            $stmt_items->bind_param("i", $order_id);
                            $stmt_items->execute();
                            $order_items_result = $stmt_items->get_result();

                            if ($order_items_result->num_rows > 0):
                                while ($item = $order_items_result->fetch_assoc()):
                            ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                                        <td><?php echo htmlspecialchars($item['addons']); ?></td>
                                        <td><?php echo htmlspecialchars($item['comment']); ?></td>
                                        <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                    </tr>
                            <?php
                                endwhile;
                            else:
                                echo "<tr><td colspan='6'>No items found for this order.</td></tr>";
                            endif;
                            ?>
                        </tbody>
                    </table>

                    <!-- Payment Form -->
                    <form method="POST" action="process_payment.php">
                        <input type="hidden" name="counter_id" value="<?php echo $counter_order['id']; ?>">
                        <input type="hidden" name="order_id" value="<?php echo $counter_order['order_id']; ?>">
                        <input type="hidden" name="total_price" value="<?php echo $counter_order['total_price']; ?>">
                        <input type="hidden" name="order_type" value="<?php echo htmlspecialchars($counter_order['order_type']); ?>">
                        <div class="mb-3">
                            <label for="amount_paid_<?php echo $counter_order['order_id']; ?>" class="form-label">Amount Paid</label>
                            <input type="number" step="0.01" class="form-control" id="amount_paid_<?php echo $counter_order['order_id']; ?>" name="amount_paid" required>
                        </div>
                        <button type="submit" name="pay_order" class="btn btn-success">Complete Payment</button>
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
