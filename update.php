<?php
require 'db.php';


if (!isset($_GET['id'])) {
    redirect("view.php");
}

$id = $_GET['id'];


$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Record not found.");
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $email = $_POST['email'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $sql = "UPDATE users 
                SET username = :username, password = :password, email = :email
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':username' => $username,
            ':password' => $password,
            ':email' => $email,
        ]);
    } else {
   
        $sql = "UPDATE users 
                SET username = :username, email = :email
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':username' => $username,
            ':email' => $email,
        ]);
    }

    redirect("view.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h4>Edit User</h4>
        </div>
        <div class="card-body">
            <form method="POST">

                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" 
                           value="<?= htmlspecialchars($data['username']) ?>" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" 
                           placeholder="Leave blank to keep current password">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" 
                           value="<?= htmlspecialchars($data['email']) ?>" required>
                </div>

                <button type="submit" class="btn btn-success">Update</button>
                <a href="view.php" class="btn btn-secondary">Back</a>

            </form>
        </div>
    </div>
</div>

</body>
</html>