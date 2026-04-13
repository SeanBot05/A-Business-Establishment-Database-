<?php require_once 'core/dbConfig.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apex Gym</title>
</head>
<body>

    <?php
    // inserting a new gym location
    $sql = "INSERT INTO branches (id, location_name, address, phone_number) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([3, 'Uptown Apex', '789 Pine Rd', '555-0303'])) {
        echo "<h1>Success!</h1>";
        echo "New branch successfully opened";
    } else {
        echo "<h1>Error!</h1>";
        echo "<p>Failed to insert the record.</p>";

    }

    ?>



</body>
</html>