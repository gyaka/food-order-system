<?php
session_start();
include 'food_database.php'; // Include the database connection

// Check if the table ID is set in the session or provided via QR code scan
if (isset($_GET['table_id']) && isset($_GET['table_name'])) {
    // Set the table ID and name from the QR code data
    $_SESSION['table_id'] = intval($_GET['table_id']);
    $_SESSION['table_name'] = htmlspecialchars($_GET['table_name']);
} elseif (!isset($_SESSION['table_id']) || !isset($_SESSION['table_name'])) {
    // Redirect to the table selection page if no table is set
    header("Location: select_table.php");
    exit();
}

// Capture table details from the session
$table_id = $_SESSION['table_id'];
$table_name = $_SESSION['table_name'];

// Ensure the cart is initialized
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add item to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $item_id = intval($_POST['item_id']);
    $quantity = intval($_POST['quantity']);
    $order_type = htmlspecialchars($_POST['order_type']);
    $comment = htmlspecialchars($_POST['comment'] ?? '');
    $addons = isset($_POST['addons']) ? array_map('htmlspecialchars', $_POST['addons']) : [];

    if ($quantity <= 0) {
        $error_message = "Quantity must be a positive number.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ?");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $item = $result->fetch_assoc();

        if ($item) {
            $found = false;

            // Check if the item already exists in the cart
            foreach ($_SESSION['cart'] as &$cart_item) {
                if ($cart_item['id'] === $item['id'] && $cart_item['order_type'] === $order_type) {
                    $cart_item['quantity'] += $quantity;
                    $cart_item['addons'] = array_merge($cart_item['addons'], $addons);
                    $cart_item['comment'] .= " " . $comment;
                    $found = true;
                    break;
                }
            }

            // If not found, add a new entry to the cart
            if (!$found) {
                $_SESSION['cart'][] = [
                    'id' => $item['id'],
                    'name' => htmlspecialchars($item['name']),
                    'price' => floatval($item['price']),
                    'quantity' => $quantity,
                    'addons' => $addons,
                    'comment' => $comment,
                    'order_type' => $order_type,
                ];
            }

            $success_message = "Item added to cart successfully!";
        } else {
            $error_message = "Item not found!";
        }
    }
}

// Fetch menu items
$menu_items_result = $conn->query("SELECT * FROM menu_items");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Menu</h1>

        <!-- Display Success/Error Messages -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php elseif (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Table Information -->
        <div class="alert alert-info">
            <strong>Table:</strong> <?php echo $table_name; ?> (ID: <?php echo $table_id; ?>)
        </div>

        <!-- Menu Items -->
        <div class="row">
            <?php while ($menu_item = $menu_items_result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($menu_item['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($menu_item['name']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($menu_item['name']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($menu_item['description']); ?></p>
                            <p class="card-text"><strong>$<?php echo number_format($menu_item['price'], 2); ?></strong></p>
                            <form method="POST">
                                <input type="hidden" name="item_id" value="<?php echo $menu_item['id']; ?>">
                                <div class="mb-3">
                                    <label for="quantity" class="form-label">Quantity</label>
                                    <input type="number" name="quantity" min="1" value="1" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="order_type" class="form-label">Order Type</label>
                                    <select name="order_type" class="form-select" required>
                                        <option value="Eat Here">Eat Here</option>
                                        <option value="Take Away">Take Away</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="addons" class="form-label">Add-ons</label>
                                    <select name="addons[]" multiple class="form-select">
                                        <option value="Extra Cheese">Extra Cheese</option>
                                        <option value="Bacon">Bacon</option>
                                        <option value="Fries">Fries</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Special Instructions</label>
                                    <textarea name="comment" class="form-control" rows="3"></textarea>
                                </div>
                                <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Cart Section -->
        <h2 class="mt-5">Your Cart</h2>
        <?php if (!empty($_SESSION['cart'])): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Order Type</th>
                        <th>Add-ons</th>
                        <th>Comments</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $cart_total = 0; ?>
                    <?php foreach ($_SESSION['cart'] as $cart_item): ?>
                        <tr>
                            <td><?php echo $cart_item['name']; ?></td>
                            <td><?php echo $cart_item['quantity']; ?></td>
                            <td><?php echo $cart_item['order_type']; ?></td>
                            <td><?php echo implode(", ", $cart_item['addons']); ?></td>
                            <td><?php echo $cart_item['comment']; ?></td>
                            <td>$<?php echo number_format($cart_item['quantity'] * $cart_item['price'], 2); ?></td>
                        </tr>
                        <?php $cart_total += $cart_item['quantity'] * $cart_item['price']; ?>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">Total:</th>
                        <th>$<?php echo number_format($cart_total, 2); ?></th>
                    </tr>
                </tfoot>
            </table>
            
            <!-- Confirm Order Button -->
            <div class="d-grid gap-2 mb-5">
                <a href="send_order.php" class="btn btn-success btn-lg">Confirm Order</a>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Your cart is empty. Add items from the menu above.</div>
        <?php endif; ?>
    </div>
</body>
</html>
