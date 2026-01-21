<?php
session_start();
include 'food_database.php';

// Fetch completed orders
$stmt = $conn->prepare("SELECT * FROM orders WHERE status = 'Completed'");
$stmt->execute();
$completed_orders_result = $stmt->get_result();

// Calculate total earnings
$total_earnings = 0;
while ($order = $completed_orders_result->fetch_assoc()) {
    $total_earnings += $order['total_price'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Completed Orders</h1>

        <h4>Total Earnings: $<?php echo number_format($total_earnings, 2); ?></h4>

        <table class="table table-striped mt-4">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Table ID</th>
                    <th>Total Price</th>
                    <th>Order Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch completed orders and display them
                $completed_orders_result->data_seek(0); // Reset pointer to the result set
                while ($order = $completed_orders_result->fetch_assoc()):
                ?>
                    <tr>
                        <td><?php echo $order['id']; ?></td>
                        <td><?php echo $order['table_id']; ?></td>
                        <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                        <td><?php echo date("Y-m-d H:i:s", strtotime($order['updated_at'])); ?></td> <!-- Use updated_at to show completion date -->
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Button to go back to admin.php -->
        <div class="text-center mt-4">
            <a href="admin.php" class="btn btn-primary">Back to Admin</a>
        </div>
    </div>
</body>
</html>
