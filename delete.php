<?php
require 'db.php';

if (!isset($_GET['id'])) {
    redirect("view.php");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
$stmt->execute([':id' => $id]);

redirect("view.php");
?>