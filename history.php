<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Get filters
$type_filter = isset($_GET['type']) ? $_GET['type'] : '';
$month_filter = isset($_GET['month']) ? $_GET['month'] : date('m');
$year_filter = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Map user-friendly type to DB table and fields
$type_map = [
    'monthly_funds' => [
        'label' => 'Monthly Funds',
        'sql' => "SELECT mf.id, 'monthly_funds' AS transaction_type, mf.date AS transaction_date, mf.name, mf.amount, a.account_name
                  FROM monthly_funds mf
                  JOIN accounts a ON mf.credit_account = a.id"
    ],
    'major_monthly_funds' => [
        'label' => 'Major Monthly Funds',
        'sql' => "SELECT mmf.id, 'major_monthly_funds', mmf.date AS transaction_date, mmf.name, mmf.amount, a.account_name
                  FROM major_monthly_funds mmf
                  JOIN accounts a ON mmf.credit_account = a.id"
    ],
    'monthly_debit' => [
        'label' => 'Monthly Expenses',
        'sql' => "SELECT md.id, 'monthly_debit', md.date AS transaction_date, md.details AS name, md.amount, a.account_name
                  FROM monthly_debit md
                  JOIN accounts a ON md.debit_account = a.id"
    ]
];

$final_sql = '';
if ($type_filter && isset($type_map[$type_filter])) {
    $final_sql = $type_map[$type_filter]['sql'] . " WHERE MONTH(date) = '$month_filter' AND YEAR(date) = '$year_filter' ORDER BY date ASC";
} else {
    // Default view: union all
    $final_sql = "
        SELECT mf.id, 'monthly_funds' AS transaction_type, mf.date AS transaction_date, mf.name, mf.amount, a.account_name
        FROM monthly_funds mf
        JOIN accounts a ON mf.credit_account = a.id
        WHERE MONTH(mf.date) = '$month_filter' AND YEAR(mf.date) = '$year_filter'
        UNION ALL
        SELECT mmf.id, 'major_monthly_funds', mmf.date, mmf.name, mmf.amount, a.account_name
        FROM major_monthly_funds mmf
        JOIN accounts a ON mmf.credit_account = a.id
        WHERE MONTH(mmf.date) = '$month_filter' AND YEAR(mmf.date) = '$year_filter'
        UNION ALL
        SELECT md.id, 'monthly_debit', md.date, md.details AS name, md.amount, a.account_name
        FROM monthly_debit md
        JOIN accounts a ON md.debit_account = a.id
        WHERE MONTH(md.date) = '$month_filter' AND YEAR(md.date) = '$year_filter'
        ORDER BY transaction_date ASC
    ";
}

$result = $conn->query($final_sql);

// Handle deletion
if (isset($_GET['delete_id']) && isset($_GET['type'])) {
    $delete_id = $_GET['delete_id'];
    $type = $_GET['type'];

    $delete_sql = "DELETE FROM $type WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    header("Location: history.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Transaction History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        @media (max-width: 576px) {
            .table thead { display: none; }
            .table tbody tr {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid #444;
                border-radius: 8px;
                padding: 10px;
                background-color: #1c1c1c;
            }
            .table tbody td {
                display: block;
                width: 100%;
                text-align: right;
                padding-left: 50%;
                position: relative;
                font-size: 0.75rem;
                border: none;
                border-bottom: 1px solid #444;
            }
            .table tbody td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                top: 8px;
                font-weight: bold;
                text-align: left;
                color: #ccc;
            }
            .btn {
                font-size: 0.6rem;
                padding: 5px 10px;
            }
            .container {
                padding-left: 10px;
                padding-right: 10px;
            }
        }

        .btn-danger, .btn-warning {
            font-size: 0.75rem;
            padding: 6px 12px;
        }
    </style>
</head>
<body style="padding-bottom:10%;">
<?php include 'header.php'; ?>

<h2 class="text-center mb-4" style="padding: 5% 0; font-size: 2.5rem; font-weight: 700; color: #333;">Transaction History</h2>

<div class="container mt-3">
    <!-- Filter Form -->
    <form class="row g-3 mb-4" method="get">
        <div class="col-md-3 col-6">
            <label class="form-label fw-bold">Transaction Type</label>
            <select name="type" class="form-select">
                <option value="">All</option>
                <?php foreach ($type_map as $key => $info): ?>
                    <option value="<?= $key ?>" <?= ($type_filter == $key) ? 'selected' : '' ?>><?= $info['label'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label fw-bold">Month</label>
            <select name="month" class="form-select">
                <?php for ($m = 1; $m <= 12; $m++): 
                    $month_val = str_pad($m, 2, '0', STR_PAD_LEFT);
                    ?>
                    <option value="<?= $month_val ?>" <?= ($month_val == $month_filter) ? 'selected' : '' ?>>
                        <?= date("F", mktime(0, 0, 0, $m, 1)) ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label fw-bold">Year</label>
            <select name="year" class="form-select">
                <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                    <option value="<?= $y ?>" <?= ($y == $year_filter) ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-2 col-6 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Filter Report</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-dark table-striped shadow rounded-4">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Transaction</th>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Account</th>
                    <th>Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php $serial = 1; ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <?php $formatted_date = date("d-m-Y", strtotime($row['transaction_date'])); ?>
                        <tr>
                            <td data-label="#"><?= $serial++; ?></td>
                            <td data-label="Transaction"><?= htmlspecialchars($row['transaction_type']); ?></td>
                            <td data-label="Date"><?= $formatted_date; ?></td>
                            <td data-label="Name"><?= htmlspecialchars($row['name']); ?></td>
                            <td data-label="Account"><?= htmlspecialchars($row['account_name']); ?></td>
                            <td data-label="Amount"><?= number_format($row['amount'], 2); ?></td>
                            <td data-label="Actions">
                                <a href="edit_transaction.php?id=<?= $row['id'] ?>&type=<?= $row['transaction_type'] ?>" class="btn btn-warning me-1">Edit</a>
                                <a href="history.php?delete_id=<?= $row['id'] ?>&type=<?= $row['transaction_type'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this transaction?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center text-danger">No transactions found for selected filters.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="text-center mt-4">
    <a href="admin_dashboard.php" class="btn btn-outline-primary">Go Back to Dashboard</a>
</div>
</body>
</html>
