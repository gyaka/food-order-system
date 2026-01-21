<?php
session_start();
include 'food_database.php'; // Include the database connection

// Define an error array for validation
$errors = [];

// Handle file upload and form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $orderId = $_POST['order_id'] ?? null;
    $totalPrice = $_POST['total_price'] ?? null;
    $orderType = $_POST['order_type'] ?? null;
    $amountPaid = $_POST['amount_paid'] ?? null;

    // Validate required fields
    if (!$orderId || !$totalPrice || !$orderType || !$amountPaid) {
        $errors[] = "All fields are required.";
    }

    // Handle file upload
    if (!empty($_FILES['tng_qr_code']['name'])) {
        $targetDir = "uploads/"; // Ensure this directory exists and is writable
        $fileName = basename($_FILES['tng_qr_code']['name']);
        $targetFilePath = $targetDir . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        // Check if the file is a valid image
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($fileType), $allowedTypes)) {
            if (!move_uploaded_file($_FILES['tng_qr_code']['tmp_name'], $targetFilePath)) {
                $errors[] = "Failed to upload the QR code image.";
            }
        } else {
            $errors[] = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    } else {
        $errors[] = "Please upload your TNG QR code.";
    }

    // If no errors, insert into `completed_orders` table
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO completed_orders (order_id, total_price, order_type, created_at, amount_paid, refund) VALUES (?, ?, ?, NOW(), ?, 0)");
        $stmt->bind_param("idss", $orderId, $totalPrice, $orderType, $amountPaid);

        if ($stmt->execute()) {
            // Redirect to a success page or display a success message
            echo "<p class='text-success'>Payment processed successfully. Thank you!</p>";
            echo "<a href='menu.php' class='btn btn-primary'>Return to Menu</a>";
        } else {
            $errors[] = "Failed to record payment: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Process Payment</h1>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="order_id" class="form-label">Order ID</label>
                <input type="text" name="order_id" id="order_id" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="total_price" class="form-label">Total Price</label>
                <input type="number" step="0.01" name="total_price" id="total_price" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="order_type" class="form-label">Order Type</label>
                <select name="order_type" id="order_type" class="form-control" required>
                    <option value="Dine-in">Dine-in</option>
                    <option value="Takeaway">Takeaway</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="amount_paid" class="form-label">Amount Paid</label>
                <input type="number" step="0.01" name="amount_paid" id="amount_paid" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="tng_qr_code" class="form-label">Upload TNG QR Code</label>
                <input type="file" name="tng_qr_code" id="tng_qr_code" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Complete Payment</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
