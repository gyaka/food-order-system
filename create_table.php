<?php
session_start();
include 'food_database.php'; // Ensure this file has the database connection

// Include the PHP QR Code library
include('phpqrcode/qrlib.php');

// Handle the form submission to create a new table
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $table_name = htmlspecialchars(trim($_POST['table_name']));

    // Insert new table into the database
    $stmt = $conn->prepare("INSERT INTO tables (name) VALUES (?)");
    $stmt->bind_param("s", $table_name);
    $stmt->execute();

    // Get the newly inserted table_id
    $table_id = $stmt->insert_id;

    // Generate the QR code for the newly created table
    $qr_dir = 'qr_codes/';
    if (!is_dir($qr_dir)) {
        mkdir($qr_dir, 0755, true);
    }

    $filename = $qr_dir . "table_" . $table_id . ".png";

    // Generate QR code that encodes the URL to menu.php with table_id and table_name as query parameters
    $encoded_table_name = urlencode($table_name);
    $url = "https://afood.jom-jom.com/food%20order%20system/menu.php?table_id=$table_id&table_name=$encoded_table_name";

    QRcode::png($url, $filename);

    // Save the QR code filename into the database using the correct table_id column
    $stmt = $conn->prepare("UPDATE tables SET qr_code = ? WHERE table_id = ?");
    $stmt->bind_param("si", $filename, $table_id);
    $stmt->execute();

    // Close the statement
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Create a New Table</h1>

        <!-- Table Creation Form -->
        <form method="POST" action="" class="mb-4">
            <div class="mb-3">
                <label for="table_name" class="form-label">Table Name</label>
                <input type="text" name="table_name" id="table_name" class="form-control" placeholder="Enter table name" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Create Table</button>
        </form>

        <?php if (isset($table_id)): ?>
            <h3>Table Created Successfully!</h3>
            <p>Table Name: <?php echo htmlspecialchars($table_name); ?></p>
            <p>Table ID: <?php echo $table_id; ?></p>

            <h4>Download QR Code:</h4>
            <img src="qr_codes/table_<?php echo $table_id; ?>.png" alt="QR Code" class="img-fluid">
            <p><a href="qr_codes/table_<?php echo $table_id; ?>.png" download class="btn btn-info mt-3">Download QR Code</a></p>
        <?php endif; ?>
    </div>

    <div class="container mt-5 text-center">
        <button onclick="location.href='admin.php'" class="btn btn-primary">Go to Admin Page</button>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
