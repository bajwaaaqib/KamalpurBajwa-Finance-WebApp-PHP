<?php
include 'config.php';

// Handle month/year selection from form
$selected_month = isset($_GET['month']) ? $_GET['month'] : date('m');
$selected_year  = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Fetch monthly funds for selected month/year
$query = "
    SELECT mf.date, mf.name, mf.father_name, mf.amount, ac.account_name 
    FROM monthly_funds mf
    JOIN accounts ac ON mf.credit_account = ac.id
    WHERE MONTH(mf.date) = '$selected_month' AND YEAR(mf.date) = '$selected_year'
    ORDER BY mf.date ASC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Funds Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        @media (max-width: 576px) {
            .table {
                font-size: 0.5rem;
            }
            .btn {
                font-size: 0.5rem;
            }
            .table th, .table td {
                padding: 4px;
            }
            .container {
                padding-left: 10px;
                padding-right: 10px;
            }
        }
    </style>
</head>
<body style="padding-bottom:10%;">

<?php include 'header.php'; ?>

<div class="container mt-5">
    <h2 class="text-center mb-4" style="padding: 5% 0; font-size: 2.5rem; font-weight: 700; color: #333;">
        Monthly Funds
    </h2>

    <!-- Month/Year Selector Form -->
    <form class="row g-3 justify-content-center mb-4" method="GET" action="">
        <div class="col-md-3 col-6">
            <label for="month" class="form-label">Select Month</label>
            <select name="month" id="month" class="form-select">
                <?php
                for ($m = 1; $m <= 12; $m++) {
                    $value = str_pad($m, 2, "0", STR_PAD_LEFT);
                    $label = date("F", mktime(0, 0, 0, $m, 10));
                    $selected = ($selected_month == $value) ? 'selected' : '';
                    echo "<option value='$value' $selected>$label</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-3 col-6">
            <label for="year" class="form-label">Select Year</label>
            <select name="year" id="year" class="form-select">
                <?php
                $current_year = date('Y');
                for ($y = $current_year; $y >= 2020; $y--) {
                    $selected = ($selected_year == $y) ? 'selected' : '';
                    echo "<option value='$y' $selected>$y</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-2 col-12 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <!-- Table to Display Monthly Funds -->
    <table class="table table-dark table-striped shadow">
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Name</th>
                <th>Father's Name</th>
                <th>Amount</th>
                <th>Credit Account</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if ($result->num_rows > 0): 
                $serial = 1;
                while ($row = $result->fetch_assoc()):
                    $formatted_date = date("d-m-Y", strtotime($row['date']));
            ?>
                <tr>
                    <td><?= $serial++; ?></td>
                    <td><?= $formatted_date; ?></td>
                    <td><?= htmlspecialchars($row['name']); ?></td>
                    <td><?= htmlspecialchars($row['father_name']); ?></td>
                    <td><?= number_format($row['amount'], 2); ?></td>
                    <td><?= htmlspecialchars($row['account_name']); ?></td>
                </tr>
            <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-danger">No data found for selected month.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
