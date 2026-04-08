<?php
$host = "localhost";
$username = "root";
$password = "ncirunay9856";
$dbname = "payroll_db";

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`;");
    $pdo->exec("USE `$dbname`;");

    $sql = "CREATE TABLE IF NOT EXISTS payroll (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        position VARCHAR(100) NOT NULL,
        rate_per_day DECIMAL(10,2) NOT NULL,
        days_worked INT NOT NULL,
        total_absences INT NOT NULL,
        salary DECIMAL(10,2) NOT NULL
    )";
    $pdo->exec($sql);

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function redirect($page) {
    header("Location: $page");
    exit();
}
?>
