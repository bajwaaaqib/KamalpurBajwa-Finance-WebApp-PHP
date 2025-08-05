<?php
include 'config.php';
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

// Fetch total credit and total debit
$total_credit = $conn->query("SELECT SUM(amount) AS total FROM monthly_funds")->fetch_assoc()['total'];
$total_major_credit = $conn->query("SELECT SUM(amount) AS total FROM major_monthly_funds")->fetch_assoc()['total'];
$total_debit = $conn->query("SELECT SUM(amount) AS total FROM monthly_debit")->fetch_assoc()['total'];

// Calculate balance
$total_balance = ($total_credit + $total_major_credit) - $total_debit;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balance</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container mt-4">
    <h2 class="text-center">Balance</h2>

    <div class="row">
        <div class="col-md-6">
            <div class="alert alert-success">
                <h4>Total Credit (Monthly + Major Funds): <?= number_format($total_credit + $total_major_credit, 2) ?></h4>
            </div>
        </div>

        <div class="col-md-6">
            <div class="alert alert-danger">
                <h4>Total Debit (Expenses): <?= number_format($total_debit, 2) ?></h4>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="alert alert-info">
                <h4>Total Balance: <?= number_format($total_balance, 2) ?></h4>
            </div>
        </div>
    </div>

    <!-- Button to Add New Data -->
    <div class="row mt-4">
        <div class="col-md-12 text-center">
            <a href="monthly_funds.php" class="btn btn-primary">Manage Monthly Funds</a>
            <a href="major_funds.php" class="btn btn-success">Manage Major Funds</a>
            <a href="expenses.php" class="btn btn-danger">Manage Expenses</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
