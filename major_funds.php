<?php
include 'config.php';
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}
// Fetch major funds data
$query = "SELECT * FROM major_monthly_funds ORDER BY date DESC";
$result = $conn->query($query);

// Calculate total major funds
$total_major_funds = $conn->query("SELECT SUM(amount) AS total FROM major_monthly_funds")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Major Funds</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container mt-4">
    <h2 class="text-center">Major Funds</h2>
    <div class="row">
        <div class="col-12 mb-3">
            <h3>Total Major Funds: <?= number_format($total_major_funds, 2) ?></h3>
        </div>
    </div>

    <!-- Add Major Funds Form -->
    <div class="row">
        <div class="col-12">
            <h4>Add Major Fund Entry</h4>
            <form action="add_major_fund.php" method="POST">
                <div class="mb-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" name="date" required>
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="father_name" class="form-label">Father's Name</label>
                    <input type="text" class="form-control" name="father_name" required>
                </div>
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" step="0.01" class="form-control" name="amount" required>
                </div>
                <div class="mb-3">
                    <label for="credit_account" class="form-label">Credit Account</label>
                    <input type="text" class="form-control" name="credit_account" required>
                </div>
                <button type="submit" class="btn btn-primary">Add Major Fund</button>
            </form>
        </div>
    </div>

    <!-- Major Funds Data Table -->
    <div class="row mt-4">
        <div class="col-12">
            <h4>Existing Major Funds</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Father's Name</th>
                        <th>Amount</th>
                        <th>Credit Account</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['date']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['father_name']}</td>
                                    <td>" . number_format($row['amount'], 2) . "</td>
                                    <td>{$row['credit_account']}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>No major funds found.</td></tr>";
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
