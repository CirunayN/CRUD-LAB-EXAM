<?php
require 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM payroll WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

redirect("view.php");
?>