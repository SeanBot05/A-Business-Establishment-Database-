<?php require_once 'core/dbConfig.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apex Gym</title>
    <style>
        table { width: 80%; border-collapse: collapse; margin: 20px 0; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #dddddd; text-align: left; padding: 12px; }
        th { background-color: #333; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h1>Apex Gym Members</h1>

    <?php
        // joining members with their home branch and their enrolled classes
        $sql = "SELECT 
            members.username, 
            members.membership_type,
            branches.location_name AS branch_name, 
            classes.class_name,
            enrollments.status
        FROM members
        JOIN branches ON members.home_branch_id = branches.id
        JOIN enrollments ON members.id = enrollments.member_id
        JOIN classes ON enrollments.class_id = classes.id";

        $stmt = $pdo->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <table border="1">
            <thead>
                <tr>
                    <th>Member Username</th>
                    <th>Member Membership Type</th>
                    <th>Home Branch</th>
                    <th>Enrolled Class</th>
                    <th>Enrollment Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['membership_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['branch_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['class_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                    </tr>
                <?php endforeach;?>
            </tbody>
        </table>


<h1>Equipment Maintenance Logs</h1>

    <?php
    // joining equipment with their current branch location and maintenance history
    $sql_equip = "SELECT 
                    equipment.item_name, 
                    equipment.model_number, 
                    branches.location_name, 
                    maintenance_logs.technician_name, 
                    maintenance_logs.cost, 
                    maintenance_logs.maintenance_date
                FROM equipment
                JOIN branches ON equipment.branch_id = branches.id
                JOIN maintenance_logs ON equipment.id = maintenance_logs.equipment_id
                ORDER BY maintenance_logs.maintenance_date DESC";

    $stmt_equip = $pdo->query($sql_equip);
    $equip_rows = $stmt_equip->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <table border="1">
        <thead>
            <tr>
                <th>Item Name</th>
                <th>Model Number</th>
                <th>Branch Location</th>
                <th>Technician</th>
                <th>Repair Cost</th>
                <th>Date Serviced</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($equip_rows as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['model_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['location_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['technician_name']); ?></td>
                    <td>₱<?php echo number_format($row['cost'], 2); ?></td>
                    <td><?php echo htmlspecialchars($row['maintenance_date']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<h1>Payment History</h1>

    <?php
    // joining payments with member details to track transaction history
    $sql_pay = "SELECT 
                    members.username, 
                    members.email, 
                    payments.amount, 
                    payments.payment_method, 
                    payments.created_at
                FROM payments
                JOIN members ON payments.member_id = members.id
                ORDER BY payments.created_at DESC";

    $stmt_pay = $pdo->query($sql_pay);
    $pay_rows = $stmt_pay->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <table border="1">
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Amount Paid</th>
                <th>Method</th>
                <th>Transaction Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pay_rows as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td>₱<?php echo number_format($row['amount'], 2); ?></td>
                    <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<h1>Gym Class Schedule</h1>

    <?php
    // joining classes with assigned staff and branch locations for scheduling
    $sql_class = "SELECT 
                    classes.class_name, 
                    staff.full_name AS instructor, 
                    branches.location_name AS branch, 
                    classes.duration_minutes, 
                    classes.max_capacity
                FROM classes
                JOIN staff ON classes.staff_id = staff.id
                JOIN branches ON classes.branch_id = branches.id
                ORDER BY branches.location_name ASC";

    $stmt_class = $pdo->query($sql_class);
    $class_rows = $stmt_class->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <table border="1">
        <thead>
            <tr>
                <th>Class Name</th>
                <th>Instructor</th>
                <th>Branch</th>
                <th>Duration (Mins)</th>
                <th>Max Capacity</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($class_rows as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['class_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['instructor']); ?></td>
                    <td><?php echo htmlspecialchars($row['branch']); ?></td>
                    <td><?php echo htmlspecialchars($row['duration_minutes']); ?> mins</td>
                    <td><?php echo htmlspecialchars($row['max_capacity']); ?> members</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>