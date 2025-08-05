<?php
include 'config.php';

// Handle selected month and year or default to current
$selected_month = isset($_GET['month']) ? $_GET['month'] : date('m');
$selected_year = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Fetch data for selected month and year
$query = "
    SELECT mf.date, mf.name, mf.father_name, mf.amount, ac.account_name 
    FROM major_monthly_funds mf
    JOIN accounts ac ON mf.credit_account = ac.id
    WHERE MONTH(mf.date) = '$selected_month' AND YEAR(mf.date) = '$selected_year'
    ORDER BY mf.date ASC
";
$result = $conn->query($query);
$data_found = ($result && $result->num_rows > 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Major Funds Report</title>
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

<div class="container mt-4">
    <h2 class="text-center mb-4" style="padding: 5% 0; font-size: 2.5rem; font-weight: 700; color: #333;">
        Monthly Major Funds
    </h2>

    <!-- Filter Form -->
    <form method="get" class="row g-3 justify-content-center mb-4">
        <div class="col-md-3 col-6">
            <label class="form-label fw-bold">Select Month</label>
            <select name="month" class="form-select">
                <?php
                for ($m = 1; $m <= 12; $m++) {
                    $month_val = str_pad($m, 2, '0', STR_PAD_LEFT);
                    $selected = ($month_val == $selected_month) ? 'selected' : '';
                    echo "<option value='$month_val' $selected>" . date('F', mktime(0, 0, 0, $m, 1)) . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label fw-bold">Select Year</label>
            <select name="year" class="form-select">
                <?php
                $current_year = date('Y');
                for ($y = $current_year; $y >= $current_year - 5; $y--) {
                    $selected = ($y == $selected_year) ? 'selected' : '';
                    echo "<option value='$y' $selected>$y</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-2 col-12 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Filter Report</button>
        </div>
    </form>

    <!-- Data Table -->
    <?php if (!$data_found): ?>
        <h5 class="text-center mb-4 text-danger">No data found for the selected month.</h5>
    <?php else: ?>
        <table class="table table-dark table-striped shadow">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Father's Name</th>
                    <th>Amount</th>
                    <th>Account Name</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $serial = 1;
                while ($row = $result->fetch_assoc()):
                    $formatted_date = date('d-m-Y', strtotime($row['date']));
                ?>
                    <tr>
                        <td><?= $serial++ ?></td>
                        <td><?= $formatted_date ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['father_name']) ?></td>
                        <td><?= number_format($row['amount'], 2) ?></td>
                        <td><?= htmlspecialchars($row['account_name']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
