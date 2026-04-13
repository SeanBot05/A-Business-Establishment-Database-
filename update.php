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
    // updating enrollment status
    $enroll_id = 1;
    $new_status = 'cancelled';

    $stmt = $pdo->prepare("UPDATE enrollments SET status = ? WHERE id = ?");
    if ($stmt->execute([$new_status, $enroll_id])) {
        echo "<h1>Success!</h1>";
        echo "Enrollment status updated";
    } else {
        echo "<h1>Error!</h1>";
        echo "<p>Failed to insert the record.</p>";
    }

    ?>
</body>
</html>