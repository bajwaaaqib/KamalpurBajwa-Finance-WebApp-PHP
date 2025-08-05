<?php
include 'config.php';
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

// Fetch expenses data
$query = "SELECT * FROM monthly_debit ORDER BY date DESC";
$result = $conn->query($query);

// Calculate total expenses
$total_expenses = $conn->query("SELECT SUM(amount) AS total FROM monthly_debit")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenses</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container mt-4">
    <h2 class="text-center">Expenses</h2>
    <div class="row">
        <div class="col-12 mb-3">
            <h3>Total Expenses: <?= number_format($total_expenses, 2) ?></h3>
        </div>
    </div>

    <!-- Add Expense Form -->
    <div class="row">
        <div class="col-12">
            <h4>Add Expense Entry</h4>
            <form action="add_expense.php" method="POST">
                <div class="mb-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" name="date" required>
                </div>
                <div class="mb-3">
                    <label for="details" class="form-label">Details</label>
                    <input type="text" class="form-control" name="details" required>
                </div>
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" step="0.01" class="form-control" name="amount" required>
                </div>
                <div class="mb-3">
                    <label for="debit_account" class="form-label">Debit Account</label>
                    <input type="text" class="form-control" name="debit_account" required>
                </div>
                <button type="submit" class="btn btn-primary">Add Expense</button>
            </form>
        </div>
    </div>

    <!-- Expenses Data Table -->
    <div class="row mt-4">
        <div class="col-12">
            <h4>Existing Expenses</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Details</th>
                        <th>Amount</th>
                        <th>Debit Account</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['date']}</td>
                                    <td>{$row['details']}</td>
                                    <td>" . number_format($row['amount'], 2) . "</td>
                                    <td>{$row['debit_account']}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center'>No expenses found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
