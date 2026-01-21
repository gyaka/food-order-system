<?php
session_start();

// Include the database connection
include 'food_database.php'; 

// Fetch available tables from the database
$stmt = $conn->prepare("SELECT table_id, name, qr_code FROM tables");
$stmt->execute();
$tables_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Your Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Select Your Table</h1>

        <div class="list-group">
            <?php if ($tables_result->num_rows > 0): ?>
                <?php while ($table = $tables_result->fetch_assoc()): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?php echo htmlspecialchars($table['name']); ?></strong>
                            <br>
                            <!-- Display the QR code image -->
                            <?php if (!empty($table['qr_code'])): ?>
                                <img src="<?php echo htmlspecialchars($table['qr_code']); ?>" alt="QR Code for <?php echo htmlspecialchars($table['name']); ?>" class="img-thumbnail mt-2" style="max-width: 100px;">
                            <?php else: ?>
                                <span class="text-muted">No QR Code available</span>
                            <?php endif; ?>
                        </div>
                        <!-- Link to pass table_id and table_name -->
                        <a href="menu.php?table_id=<?php echo $table['table_id']; ?>&table_name=<?php echo urlencode($table['name']); ?>" 
                           class="btn btn-primary btn-sm">
                           Select
                        </a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center">No tables available.</p>
            <?php endif; ?>
        </div>

        <!-- Button to go to admin page -->
        <div class="text-center mt-4">
            <button onclick="location.href='admin.php'" class="btn btn-primary">Go to Admin Page</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
