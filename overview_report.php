<?php
// Include the database configuration file
include('config.php');

// Get overall credit and debit
$sql_total_credit = "SELECT SUM(amount) AS total_credit FROM monthly_funds UNION ALL SELECT SUM(amount) AS total_credit FROM major_monthly_funds";
$sql_total_debit = "SELECT SUM(amount) AS total_debit FROM monthly_debit";
$result_total_credit = $conn->query($sql_total_credit);
$result_total_debit = $conn->query($sql_total_debit);

$total_credit = 0;
$total_debit = 0;

if ($result_total_credit->num_rows > 0) {
    while ($row = $result_total_credit->fetch_assoc()) {
        $total_credit += $row['total_credit'];
    }
}

if ($result_total_debit->num_rows > 0) {
    while ($row = $result_total_debit->fetch_assoc()) {
        $total_debit += $row['total_debit'];
    }
}

// Get monthly credit and debit
$sql_monthly_report = "
    SELECT 
        MONTH(date) AS month, 
        YEAR(date) AS year, 
        SUM(IF(source = 'monthly_funds', amount, 0)) AS monthly_funds, 
        SUM(IF(source = 'major_monthly_funds', amount, 0)) AS major_monthly_funds,
        SUM(IF(source = 'monthly_debit', amount, 0)) AS monthly_debit
    FROM (
        SELECT date, amount, 'monthly_funds' AS source FROM monthly_funds
        UNION ALL
        SELECT date, amount, 'major_monthly_funds' AS source FROM major_monthly_funds
        UNION ALL
        SELECT date, amount, 'monthly_debit' AS source FROM monthly_debit
    ) AS reports
    GROUP BY year, month
    ORDER BY year DESC, month DESC;
";

$result_monthly_report = $conn->query($sql_monthly_report);

// Include the header
include('header.php');
?>

<!-- Opening body tag added here -->
<body>
<head>
<style>
	 @media (max-width: 576px) {
            .table {
                font-size: 0.5rem; /* Reduce font size */
				
            }
			.btn {  font-size: 0.5rem;
			}
            .table th, .table td {
                padding: 4px; /* Reduce padding */
            }
            .container {
                padding-left: 10px; 
                padding-right: 10px; /* Reduce padding of the container */
            }
        }
		</style>
</head>
<div class="container" style="padding-bottom:10%;">
    
     <!-- Overall Credit Section -->
	 <div class="row" style="padding-top:5%;">
        <div class="col-md-6">
            <div class="card shadow p-3 mb-4">
                <h4 class="text-center">Overall Total Credit: <span class="text-success">Rs<?= number_format($total_credit);?></span></h4>
            </div>
        </div>

        <!-- Overall Debit Section -->
        <div class="col-md-6">
            <div class="card shadow p-3 mb-4">
                <h4 class="text-center">Overall Total Debit: <span class="text-danger">Rs<?= number_format($total_debit);?></span></h4>
            </div>
        </div>
    </div>

    <!-- Monthly Report Table -->
    <div class="table-responsive shadow">
        <table class="table table-dark table-striped shadow">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Total Credit</th>
                    <th>Total Debit</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_monthly_report->num_rows > 0) {
                    while ($row = $result_monthly_report->fetch_assoc()) {
                        $total_monthly_credit = $row['monthly_funds'] + $row['major_monthly_funds'];
                        echo "<tr>";
                        echo "<td>" . $row['month'] . "-" . $row['year'] . "</td>";
                        echo "<td>" . number_format($total_monthly_credit) . "</td>";
                        echo "<td>" . number_format($row['monthly_debit']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No data available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php

// Close the database connection
$conn->close();
?>
</body>
</html>
