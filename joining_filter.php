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
        // finding active premium members in classes
        $sql = "SELECT members.username, classes.class_name, branches.location_name 
            FROM enrollments 
            JOIN members ON enrollments.member_id = members.id 
            JOIN classes ON enrollments.class_id = classes.id 
            JOIN branches ON classes.branch_id = branches.id 
            WHERE members.membership_type = 'Premium' AND enrollments.status = 'active'";

            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $premium_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo "<pre>";
            print_r($premium_list);
            echo "</pre>";
    ?>



</body>
</html>