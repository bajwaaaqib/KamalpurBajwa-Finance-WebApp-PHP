<?php
include 'config.php';

$current_date = date('l, F j, Y'); // Example: Monday, January 1, 2025

// Get the current month and year
$current_month = date('Y-m');

// Fetch total amounts for the current month
$total_monthly_funds = $conn->query("
    SELECT SUM(amount) AS total 
    FROM monthly_funds 
    WHERE DATE_FORMAT(date, '%Y-%m') = '$current_month'
")->fetch_assoc()['total'] ?? 0;

$total_major_funds = $conn->query("
    SELECT SUM(amount) AS total 
    FROM major_monthly_funds 
    WHERE DATE_FORMAT(date, '%Y-%m') = '$current_month'
")->fetch_assoc()['total'] ?? 0;

$total_expenses = $conn->query("
    SELECT SUM(amount) AS total 
    FROM monthly_debit 
    WHERE DATE_FORMAT(date, '%Y-%m') = '$current_month'
")->fetch_assoc()['total'] ?? 0;

// Overall balance (including all months)
$total_credit = $conn->query("
    SELECT SUM(amount) AS total 
    FROM monthly_funds
")->fetch_assoc()['total'] ?? 0;

$total_major_credit = $conn->query("
    SELECT SUM(amount) AS total 
    FROM major_monthly_funds
")->fetch_assoc()['total'] ?? 0;

$total_debits = $conn->query("
    SELECT SUM(amount) AS total 
    FROM monthly_debit
")->fetch_assoc()['total'] ?? 0;

$balance = ($total_credit + $total_major_credit) - $total_debits;

// Fetch monthly data for graph
$monthly_data = $conn->query("
    SELECT 
        DATE_FORMAT(date, '%Y-%m') AS month, 
        SUM(amount) AS total_monthly_fund 
    FROM monthly_funds 
    WHERE DATE_FORMAT(date, '%Y') = YEAR(CURRENT_DATE)
    GROUP BY month 
    ORDER BY month ASC
");

$months = [];
$total_credits = [];
$debits = [];

while ($row = $monthly_data->fetch_assoc()) {
    $months[] = $row['month'];
    $total_credits[] = $row['total_monthly_fund'];

    // Get the monthly major funds for the same month
    $month_major_funds = $conn->query("
        SELECT SUM(amount) AS total_major_fund 
        FROM major_monthly_funds 
        WHERE DATE_FORMAT(date, '%Y-%m') = '{$row['month']}'
    ")->fetch_assoc()['total_major_fund'] ?? 0;

    // Combine both monthly funds and major funds for total credit
    $total_credits[count($total_credits) - 1] += $month_major_funds;

    // Get the monthly expenses (debits) for the same month
    $month_expenses = $conn->query("
        SELECT SUM(amount) AS total_expense 
        FROM monthly_debit 
        WHERE DATE_FORMAT(date, '%Y-%m') = '{$row['month']}'
    ")->fetch_assoc()['total_expense'] ?? 0;

    $debits[] = $month_expenses;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        .container { margin-top: 20px; }
        .info-box {
            padding: 15%;
            border-radius: 10px;
            color: white;
            font-size: 1.8rem;
            text-align: center;
            font-weight: bold;
        }
        .funds-box { background-color: #28a745; } /* Green */
        .major-box { background-color: #17a2b8; } /* Teal */
        .expenses-box { background-color: #dc3545; } /* Red */
        .balance-box { background-color: #007bff; } /* Blue */
        . .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .icon {
        font-size: 4rem;
        margin-bottom: 15px;
    }

    .card-body h3 {
        font-size: 2rem;
        font-weight: 700;
    }

    h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #333;
    }

    /* Mobile View Fix */
    @media (max-width: 768px) {
        .info-box h3 {
            font-size: 1.5rem;
        }

        .col-6 {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }

    /* Adjusting for Extra Small Screens */
    @media (max-width: 450px) {
        .icon {
            font-size: 2.5rem;
        }
        .info-box h5 {
            font-size: 1.1rem;
        }
    }
    </style>
</head>
<body style="padding-bottom:10%;">

<?php include 'header.php'; ?>

<div class="container">
    <h1 class="text-center mb-4" style="padding: 5% 0; font-size: 2.5rem; font-weight: 700; color: #333;">Monthly Finance Overview</h1>

    <!-- Current Date Display Above Header -->
<div class="text-center mb-3">
    <span class="current-date"><?= $current_date ?></span> <!-- Display current date in attractive style -->
</div>
    <!-- Dashboard Summary -->
    <div class="row g-4">
        <!-- Monthly Funds Card -->
        <div class="col-6 col-sm-6 col-md-3">
            <div class="card shadow-lg rounded-4 border-0" style="background: linear-gradient(135deg, #28a745, #218838); color: white; transition: transform 0.3s ease;">
                <div class="card-body text-center">
                    <i class="fas fa-wallet icon mb-3" style="font-size: 4rem;"></i>
                    <h5 class="fw-bold mb-3">Mthly Funds</h5>
                    <h3 class="fw-bold"><?= number_format($total_monthly_funds) ?></h3>
                </div>
            </div>
        </div>

        <!-- Major Funds Card -->
        <div class="col-6 col-sm-6 col-md-3">
            <div class="card shadow-lg rounded-4 border-0" style="background: linear-gradient(135deg, #007bff, #0056b3); color: white; transition: transform 0.3s ease;">
                <div class="card-body text-center">
                    <i class="fas fa-hand-holding-usd icon mb-3" style="font-size: 4rem;"></i>
                    <h5 class="fw-bold mb-3">Major Funds</h5>
                    <h3 class="fw-bold"><?= number_format($total_major_funds) ?></h3>
                </div>
            </div>
        </div>

        <!-- Expenses Card -->
        <div class="col-6 col-sm-6 col-md-3">
            <div class="card shadow-lg rounded-4 border-0" style="background: linear-gradient(135deg, #dc3545, #a71d2a); color: white; transition: transform 0.3s ease;">
                <div class="card-body text-center">
                    <i class="fas fa-file-invoice-dollar icon mb-3" style="font-size: 4rem;"></i>
                    <h5 class="fw-bold mb-3">Expenses</h5>
                    <h3 class="fw-bold"><?= number_format($total_expenses) ?></h3>
                </div>
            </div>
        </div>

        <!-- Overall Balance Card -->
        <div class="col-6 col-sm-6 col-md-3">
            <div class="card shadow-lg rounded-4 border-0" style="background: linear-gradient(135deg, #ffc107, #d39e00); color: white; transition: transform 0.3s ease;">
                <div class="card-body text-center">
                    <i class="fas fa-balance-scale icon mb-3" style="font-size: 4rem;"></i>
                    <h5 class="fw-bold mb-3">Balance</h5>
                    <h3 class="fw-bold"><?= number_format($balance) ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>





<div class="container" >
    <div class="card shadow-lg border-0 rounded-4" style="padding:20px; background: linear-gradient(135deg, #007bff, #6610f2); color: white;">
        <div class="card-body text-center p-4">
            <h4 class="fw-bold">🤝 We're Waiting for Your Funds</h4>
            <p class="mb-3">Your support makes a difference! Contribute to our cause by sending funds to:</p>
            
            <div class="p-3 bg-white text-dark rounded-3">
                <h5 class="fw-bold mb-1">🏦 Al Habib Bank</h5>
                <p class="mb-1"><strong>Account Holder:</strong> Kashif Mehmood</p>
                <p class="mb-1"><strong>IBAN:</strong> <span class="text-primary">PK95BAHL0225009500281201</span></p>
                <p class="mb-0"><strong>Raast ID:</strong> <span class="text-success">03312742225</span></p>
            </div>

            <p class="mt-3 fst-italic text-white-50">Every contribution counts. Thank you for your generosity! ❤️</p>
        </div>
    </div>
</div>



    <!-- Chart Section -->
    <div class="container">
        <h2 class="text-center mb-4" style="padding: 5% 0; font-size: 2.5rem; font-weight: 700; color: #333;">Credit vs. Debit</h2>
        <canvas id="financeChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var ctx = document.getElementById('financeChart').getContext('2d');
        var financeChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($months) ?>,
                datasets: [
                    {
                        label: 'Monthly Credit',
                        data: <?= json_encode($total_credits) ?>,
                        backgroundColor: '#007bff',
                        borderColor: '#007bff',
                        borderWidth: 1
                    },
                    {
                        label: 'Monthly Debit',
                        data: <?= json_encode($debits) ?>,
                        backgroundColor: '#dc3545',
                        borderColor: '#dc3545',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Amount (in PKR Rupees)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Month'
                        },
                        ticks: {
                            autoSkip: false
                        }
                    }
                }
            }
        });
    });
</script>
<?php include 'footer.php'; ?>
</body>
</html>
