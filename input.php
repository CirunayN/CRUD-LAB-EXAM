<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee Payroll</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container" style="max-width: 500px;">
    <div class="header">
        <h2>Add Payroll Entry</h2>
    </div>
    
    <form method="POST" action="create.php">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Position</label>
            <select name="position" required>
                <option value="">Select Position...</option>
                <option value="Admin">Admin - 500/day</option>
                <option value="Cashier">Cashier - 300/day</option>
                <option value="Staff">Staff - 250/day</option>
                <option value="Manager">Manager - 800/day</option>
            </select>
        </div>

        <div class="form-group">
            <label>Days Worked</label>
            <input type="number" name="days_worked" value="0" min="0" required>
        </div>

        <div class="form-group">
            <label>Total Absences</label>
            <input type="number" name="total_absences" value="0" min="0" required>
        </div>

        <div class="mb-3" style="display:flex; justify-content:space-between; margin-top:20px;">
            <button type="submit" class="btn btn-success">Save Record</button>
            <a href="view.php" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>



</body>
</html>