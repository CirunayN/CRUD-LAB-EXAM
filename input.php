<!DOCTYPE html>
<html>
<head>
    <title>Create Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Create Users</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="create.php">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="text" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">Save</button>
                <a href="view.php" class="btn btn-secondary">View User List</a>
            </form>
        </div>
    </div>
</div>
</form>
</body>
</html>