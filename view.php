<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM payroll ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payroll List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Payroll System</h2>
    </div>
    
    <div class="mb-3">
        <a href="input.php" class="btn btn-primary">Add New Employee</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Position</th>
                <th>Rate per Day</th>
                <th>Days Worked</th>
                <th>Absences</th>
                <th>Salary</th>
                <th width="150">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($rows) > 0): ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['position']) ?></td>
                        <td><?= htmlspecialchars($row['rate_per_day']) ?></td>
                        <td><?= htmlspecialchars($row['days_worked']) ?></td>
                        <td><?= htmlspecialchars($row['total_absences']) ?></td>
                        <td><strong><?= htmlspecialchars($row['salary']) ?></strong></td>
                        <td class="actions">
                            <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-warning">Edit</a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center;">No existing payroll records.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>