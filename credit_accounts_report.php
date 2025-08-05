<?php
include 'config.php'; // Database connection

// Fetch all accounts from the accounts table
$accounts = $conn->query("SELECT id, account_name FROM accounts");

// Initialize an array to store account balances
$account_balances = [];

while ($row = $accounts->fetch_assoc()) {
    $account_id = $row['id'];
    $account_name = $row['account_name'];

    // Get total funds from monthly_funds
    $monthly_funds = $conn->query("SELECT SUM(amount) AS total FROM monthly_funds WHERE credit_account = $account_id")->fetch_assoc()['total'] ?? 0;

    // Get total funds from major_monthly_funds
    $major_funds = $conn->query("SELECT SUM(amount) AS total FROM major_monthly_funds WHERE credit_account = $account_id")->fetch_assoc()['total'] ?? 0;

    // Get total debits from monthly_debit
    $monthly_debits = $conn->query("SELECT SUM(amount) AS total FROM monthly_debit WHERE debit_account = $account_id")->fetch_assoc()['total'] ?? 0;

    // Calculate final balance per account
    $final_balance = ($monthly_funds + $major_funds) - $monthly_debits;

    // Store result
    $account_balances[] = [
        'account_name' => $account_name,
        'balance' => $final_balance
    ];
}

// Calculate overall total balance
$total_balance = array_sum(array_column($account_balances, 'balance'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credit Accounts Report</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
</head>
<body style="padding-bottom:10%;">
<?php include 'header.php'; ?>
    <div class="container mt-4">
        <h2 class="text-center" style="padding: 5% 0; font-size: 2.5rem; font-weight: 700; color: #333;">Credit Accounts Report</h2>
        <div class="card shadow p-3 mb-4">
            <h4 class="text-center">Total Available Balance: <span class="text-success">Rs<?= number_format($total_balance) ?></span></h4>
        </div>

        <table class="table table-dark table-striped shadow">
            <thead class="table-dark">
                <tr>
                    <th>No.</th>
                    <th>Account Name</th>
                    <th>Balance (Rs)</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $count = 1;
                foreach ($account_balances as $account) { ?>
                    <tr>
                        <td><?= $count++ ?></td>
                        <td><?= htmlspecialchars($account['account_name']) ?></td>
                        <td class="text-left"><?= number_format($account['balance'], 0) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
