<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

 
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $email    = $_POST['email'] ?? '';

   
    if (!empty($username) && !empty($password) && !empty($email)) {

        $sql = "INSERT INTO users (username, password, email)
                VALUES (:username, :password, :email)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':password' => $password,
            ':email'    => $email
        ]);

        redirect("input.php");

    } else {
        echo "All fields are required!";
    }
}
?>