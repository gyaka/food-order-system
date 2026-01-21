<?php
session_start();

// Check if the user is logged in as an admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: admin_login.php"); // Redirect if not logged in as admin
    exit;
}

include 'food_database.php'; // Include database connection

// Handle form submission to add a new menu item
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_name = htmlspecialchars(trim($_POST['item_name']));
    $item_description = htmlspecialchars(trim($_POST['item_description']));
    $item_price = $_POST['item_price'];
    $item_category = $_POST['item_category']; // New category field
    $item_tags = htmlspecialchars(trim($_POST['item_tags'])); // New tags field

    // File upload logic
    $image_file = $_FILES['item_image']['name'];
    $image_tmp = $_FILES['item_image']['tmp_name'];
    $target_dir = "uploads/"; // Ensure uploads folder exists
    $unique_name = uniqid() . "_" . basename($image_file); // Unique file name
    $target_file = $target_dir . $unique_name;
    $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if the directory exists, create it if not
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    // Validate image file type and size
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($image_file_type, $allowed_types)) {
        $error_message = "Only JPG, JPEG, PNG & GIF files are allowed.";
    } elseif ($_FILES['item_image']['size'] > 500000) { // 500 KB file size limit
        $error_message = "File too large. Maximum size is 500 KB.";
    } else {
        // Attempt to move the uploaded file
        if (move_uploaded_file($image_tmp, $target_file)) {
            // Insert menu item into the database with image path, category, and tags
            $stmt = $conn->prepare("INSERT INTO menu_items (name, description, price, image, category, tags) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt === false) {
                die("Error in SQL statement: " . $conn->error);
            }

            $stmt->bind_param("ssdsds", $item_name, $item_description, $item_price, $target_file, $item_category, $item_tags);

            if ($stmt->execute()) {
                $success_message = "Menu item added successfully!";
            } else {
                $error_message = "Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $error_message = "Error uploading the file.";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow p-4">
            <h2 class="mb-4">Admin Dashboard</h2>

            <!-- Success or Error Messages -->
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <!-- Add Menu Item Form -->
            <h4>Add Menu Item</h4>
            <form method="post" enctype="multipart/form-data" class="mb-4">
                <div class="mb-3">
                    <label for="item_name" class="form-label">Item Name</label>
                    <input type="text" name="item_name" id="item_name" class="form-control" placeholder="Enter item name" required>
                </div>
                <div class="mb-3">
                    <label for="item_description" class="form-label">Item Description</label>
                    <textarea name="item_description" id="item_description" class="form-control" placeholder="Enter item description" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="item_price" class="form-label">Item Price</label>
                    <input type="number" step="0.01" name="item_price" id="item_price" class="form-control" placeholder="Enter item price" required>
                </div>
                <div class="mb-3">
                    <label for="item_category" class="form-label">Item Category</label>
                    <select name="item_category" id="item_category" class="form-control" required>
                        <option value="">Select Category</option>
                        <option value="Appetizer">Appetizer</option>
                        <option value="Main Dish">Main Dish</option>
                        <option value="Dessert">Dessert</option>
                        <option value="Drink">Drink</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="item_tags" class="form-label">Item Tags (optional)</label>
                    <input type="text" name="item_tags" id="item_tags" class="form-control" placeholder="e.g., Vegetarian, Spicy">
                </div>
                <div class="mb-3">
                    <label for="item_image" class="form-label">Item Image</label>
                    <input type="file" name="item_image" id="item_image" class="form-control" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Add Menu Item</button>
            </form>

            <h4>Admin Actions</h4>
<div class="d-flex flex-column">
    <a href="order.php" class="btn btn-primary mb-2">View Orders</a>
    <a href="menu.php" class="btn btn-secondary mb-2">Manage Menu</a>
    <a href="admin_register.php" class="btn btn-info mb-2">Create New Admin Account</a>
    <a href="create_table.php" class="btn btn-warning mb-2">Create New Table</a>
    <a href="completed_orders.php" class="btn btn-success mb-2">View Completed Orders</a> <!-- Completed Orders Button -->
    <a href="counter.php" class="btn btn-dark mb-2">Go to Counter</a> <!-- Counter Button -->
    <a href="logout.php" class="btn btn-danger">Logout</a>
</div>



        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
