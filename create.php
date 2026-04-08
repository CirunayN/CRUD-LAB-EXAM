<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST['name'] ?? '';
    $position = $_POST['position'] ?? '';
    $days_worked = $_POST['days_worked'] ?? 0;
    $total_absences = $_POST['total_absences'] ?? 0;

    if (!empty($name) && !empty($position)) {

        $rates = [
            'Admin' => 500,
            'Cashier' => 300,
            'Staff' => 250,
            'Manager' => 800
        ];
        $rate_per_day = isset($rates[$position]) ? $rates[$position] : 0;
        $days_worked = intval($days_worked);
        $total_absences = intval($total_absences);

        $salary = ($days_worked - $total_absences) * $rate_per_day;
        if ($salary < 0) $salary = 0;

        $sql = "INSERT INTO payroll (name, position, rate_per_day, days_worked, total_absences, salary)
                VALUES (:name, :position, :rate_per_day, :days_worked, :total_absences, :salary)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':position' => $position,
            ':rate_per_day' => $rate_per_day,
            ':days_worked' => $days_worked,
            ':total_absences' => $total_absences,
            ':salary' => $salary
        ]);

        redirect("view.php");

    } else {
        echo "Name and Position are required!";
    }
}
?>