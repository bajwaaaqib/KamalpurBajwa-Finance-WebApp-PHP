<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

$id = $_GET['id'] ?? null;
$type = $_GET['type'] ?? null;

if (!$id || !$type) {
    echo "Invalid request.";
    exit();
}

$table_map = [
    'monthly_funds' => ['name', 'credit_account'],
    'major_monthly_funds' => ['name', 'credit_account'],
    'monthly_debit' => ['details', 'debit_account']
];

$columns = $table_map[$type] ?? null;
if (!$columns) {
    echo "Invalid table type.";
    exit();
}

$name_column = $columns[0];
$account_column = $columns[1];

// Fetch accounts
$accounts_result = $conn->query("SELECT * FROM accounts");

// Fetch transaction data
$stmt = $conn->prepare("SELECT date, {$name_column} AS name, amount, {$account_column} AS account FROM $type WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $name = $_POST['name'];
    $amount = $_POST['amount'];
    $account = $_POST['account'];

    $update_sql = "UPDATE $type SET date = ?, {$name_column} = ?, amount = ?, {$account_column} = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssdii", $date, $name, $amount, $account, $id);
    $update_stmt->execute();

    header("Location: history.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Edit Transaction - <?= ucwords(str_replace('_', ' ', $type)) ?></h2>
    <form method="POST" class="shadow p-4 rounded bg-white">
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" value="<?= $data['date'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label><?= $type === 'monthly_debit' ? 'Details' : 'Name' ?></label>
            <input type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Amount</label>
            <input type="number" name="amount" value="<?= $data['amount'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Account</label>
            <select name="account" class="form-select" required>
                <?php while ($row = $accounts_result->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>" <?= $row['id'] == $data['account'] ? 'selected' : '' ?>>
                        <?= $row['account_name'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="history.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
