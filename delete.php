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
    // deleting a payment by id
    $payment_id = 2;
    $stmt = $pdo->prepare("DELETE FROM payments WHERE id = ?");

    if ($stmt->execute([$payment_id])) {
        echo "<h1>Success!</h1>";
        echo "Payment record removed";
    } else {
        echo "<h1>Error!</h1>";
        echo "<p>Failed to insert the record.</p>";
    }

    ?>
</body>
</html>