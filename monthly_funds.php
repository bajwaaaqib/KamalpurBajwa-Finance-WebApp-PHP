<?php
session_start();
include('config.php'); // Ensure that you have a config.php file for database connection

// Check if the user is logged in and is an admin
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

// Fetch the current month's funds
$current_month = date('m');
$current_year = date('Y');
$sql = "SELECT SUM(amount) AS total_funds FROM monthly_funds WHERE MONTH(date) = '$current_month' AND YEAR(date) = '$current_year'";
$result = $conn->query($sql);
$current_month_total = $result->fetch_assoc()['total_funds'];

// Handle the month selection for viewing previous records
$selected_month = isset($_GET['month']) ? $_GET['month'] : $current_month;
$selected_year = isset($_GET['year']) ? $_GET['year'] : $current_year;
$sql = "SELECT * FROM monthly_funds WHERE MONTH(date) = '$selected_month' AND YEAR(date) = '$selected_year' ORDER BY date DESC";
$funds_result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Funds</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?include 'header.php'?>
<div class="container mt-5">
   
    
    <!-- Current Month Funds Section -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h4>Total Funds for <?= date("F Y"); ?>: <?= number_format($current_month_total, 2); ?> </h4>
        </div>
    </div>

    <!-- Month and Year Selection for Viewing Records -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form method="GET" action="">
                <div class="form-row">
                    <div class="col-md-4">
                        <select class="form-control" name="month">
                            <option value="1" <?= ($selected_month == 1) ? 'selected' : ''; ?>>January</option>
                            <option value="2" <?= ($selected_month == 2) ? 'selected' : ''; ?>>February</option>
                            <option value="3" <?= ($selected_month == 3) ? 'selected' : ''; ?>>March</option>
                            <option value="4" <?= ($selected_month == 4) ? 'selected' : ''; ?>>April</option>
                            <option value="5" <?= ($selected_month == 5) ? 'selected' : ''; ?>>May</option>
                            <option value="6" <?= ($selected_month == 6) ? 'selected' : ''; ?>>June</option>
                            <option value="7" <?= ($selected_month == 7) ? 'selected' : ''; ?>>July</option>
                            <option value="8" <?= ($selected_month == 8) ? 'selected' : ''; ?>>August</option>
                            <option value="9" <?= ($selected_month == 9) ? 'selected' : ''; ?>>September</option>
                            <option value="10" <?= ($selected_month == 10) ? 'selected' : ''; ?>>October</option>
                            <option value="11" <?= ($selected_month == 11) ? 'selected' : ''; ?>>November</option>
                            <option value="12" <?= ($selected_month == 12) ? 'selected' : ''; ?>>December</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-control" name="year">
                            <option value="<?= $current_year; ?>" selected><?= $current_year; ?></option>
                            <option value="<?= $current_year - 1; ?>"><?= $current_year - 1; ?></option>
                            <option value="<?= $current_year + 1; ?>"><?= $current_year + 1; ?></option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">View Records</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table to Display Monthly Funds -->
    <h3>Funds for <?= date("F Y", strtotime("$selected_year-$selected_month-01")); ?></h3>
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
            <?php while ($row = $funds_result->fetch_assoc()) { ?>
                <tr>
                    <td><?= date("d M Y", strtotime($row['date'])); ?></td>
                    <td><?= $row['name']; ?></td>
                    <td><?= $row['father_name']; ?></td>
                    <td><?= number_format($row['amount'], 2); ?></td>
                    <td><?= $row['credit_account']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- Form to Add New Record -->
    <div class="mt-4">
        <h4>Add New Monthly Fund</h4>
        <form method="POST" action="add_monthly_fund.php">
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" class="form-control" name="date" required>
            </div>
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            <div class="form-group">
                <label for="father_name">Father's Name</label>
                <input type="text" class="form-control" name="father_name" required>
            </div>
            <div class="form-group">
                <label for="amount">Amount</label>
                <input type="number" class="form-control" name="amount" required>
            </div>
            <div class="form-group">
                <label for="credit_account">Credit Account</label>
                <input type="text" class="form-control" name="credit_account" required>
            </div>
            <button type="submit" class="btn btn-success">Add Fund</button>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
