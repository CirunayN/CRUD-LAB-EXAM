<?php
require 'db.php';

if (!isset($_GET['id'])) {
    redirect("view.php");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM payroll WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Record not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'] ?? '';
    $position = $_POST['position'] ?? '';
    $days_worked = $_POST['days_worked'] ?? 0;
    $total_absences = $_POST['total_absences'] ?? 0;

    $days_worked = intval($days_worked);
    $total_absences = intval($total_absences);

    $rates = [
        'Admin' => 500,
        'Cashier' => 300,
        'Staff' => 250,
        'Manager' => 800
    ];
    $rate_per_day = isset($rates[$position]) ? $rates[$position] : 0;
    $salary = ($days_worked - $total_absences) * $rate_per_day;
    if ($salary < 0) $salary = 0;

    $sql = "UPDATE payroll 
            SET name = :name, position = :position, rate_per_day = :rate_per_day, 
                days_worked = :days_worked, total_absences = :total_absences, salary = :salary
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':name' => $name,
        ':position' => $position,
        ':rate_per_day' => $rate_per_day,
        ':days_worked' => $days_worked,
        ':total_absences' => $total_absences,
        ':salary' => $salary
    ]);

    redirect("view.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Payroll Entry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container" style="max-width: 500px;">
    <div class="header">
        <h2>Edit Payroll Entry</h2>
    </div>
    
    <form method="POST">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Position</label>
            <select name="position" required>
                <option value="Admin" <?= $data['position'] === 'Admin' ? 'selected' : '' ?>>Admin - 500/day</option>
                <option value="Cashier" <?= $data['position'] === 'Cashier' ? 'selected' : '' ?>>Cashier - 300/day</option>
                <option value="Staff" <?= $data['position'] === 'Staff' ? 'selected' : '' ?>>Staff - 250/day</option>
                <option value="Manager" <?= $data['position'] === 'Manager' ? 'selected' : '' ?>>Manager - 800/day</option>
            </select>
        </div>

        <div class="form-group">
            <label>Days Worked</label>
            <input type="number" name="days_worked" value="<?= htmlspecialchars($data['days_worked']) ?>" min="0" required>
        </div>

        <div class="form-group">
            <label>Total Absences</label>
            <input type="number" name="total_absences" value="<?= htmlspecialchars($data['total_absences']) ?>" min="0" required>
        </div>

        <div class="mb-3" style="display:flex; justify-content:space-between; margin-top:20px;">
            <button type="submit" class="btn btn-warning">Update Record</button>
            <a href="view.php" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>



</body>
</html>