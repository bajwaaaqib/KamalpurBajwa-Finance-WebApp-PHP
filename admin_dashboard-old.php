<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .container { margin-top: 20px; }
        .info-box {
            padding: 25px;
            border-radius: 10px;
            color: white;
            font-size: 1.5rem;
            text-align: center;
        }
        .funds-box { background-color: #007bff; } /* Blue */
        .major-box { background-color: #28a745; } /* Green */
        .expenses-box { background-color: #dc3545; } /* Red */
        .balance-box { background-color: #17a2b8; } /* Teal */
        .icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .btn-custom { width: 100%; padding: 10px; font-size: 1.2rem; }
		
		
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <h2 class="text-center mb-4" style="padding:5%;">Admin Dashboard</h2>

    <?php
    // Fetch total amounts
    $total_monthly_funds = $conn->query("SELECT SUM(amount) AS total FROM monthly_funds")->fetch_assoc()['total'] ?? 0;
    $total_major_funds = $conn->query("SELECT SUM(amount) AS total FROM major_monthly_funds")->fetch_assoc()['total'] ?? 0;
    $total_expenses = $conn->query("SELECT SUM(amount) AS total FROM monthly_debit")->fetch_assoc()['total'] ?? 0;
    $balance = $total_monthly_funds + $total_major_funds - $total_expenses;
    ?>

    <!-- Dashboard Summary -->
    <div class="row g-4 text-center">
        <div class="col-md-6">
            <div class="info-box funds-box">
                <i class="fas fa-wallet icon"></i><br>
                Monthly Funds: <?= number_format($total_monthly_funds, 2) ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="info-box major-box">
                <i class="fas fa-hand-holding-usd icon"></i><br>
                Major Funds: <?= number_format($total_major_funds, 2) ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="info-box expenses-box">
                <i class="fas fa-money-bill-wave icon"></i><br>
                Expenses: <?= number_format($total_expenses, 2) ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="info-box balance-box">
                <i class="fas fa-balance-scale icon"></i><br>
                Balance: <?= number_format($balance, 2) ?>
            </div>
        </div>
    </div>

    <!-- Admin Actions -->
    <h3 class="text-center mt-5">Manage Finance</h3>
    <div class="row">
        <div class="col-md-4 mb-3">
            <a href="add_funds.php" class="btn btn-outline-success btn-custom">Add Monthly Funds</a>
        </div>
        <div class="col-md-4 mb-3">
            <a href="add_major_funds.php" class="btn btn-outline-info btn-custom">Add Major Funds</a>
        </div>
        <div class="col-md-4 mb-3">
            <a href="add_expenses.php" class="btn btn-outline-danger btn-custom">Add Expenses</a>
        </div>
        <div class="col-md-12 mb-3">
            <a href="create_account.php" class="btn btn-outline-warning btn-custom">Create Account</a>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
