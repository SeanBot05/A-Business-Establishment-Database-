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

        // linking members to classes through the enrollment bridge table
        $sql = "SELECT members.username, classes.class_name, enrollments.status 
            FROM enrollments 
            JOIN members ON enrollments.member_id = members.id 
            JOIN classes ON enrollments.class_id = classes.id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo "<pre>";
            print_r($results);
            echo "</pre>";

    ?>



</body>
</html>