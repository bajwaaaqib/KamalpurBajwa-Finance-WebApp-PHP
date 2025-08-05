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
        .logout-btn { margin-top: 30px; }
        /* Custom Styles for Mobile Bottom Tab */
/* Custom Styles for Mobile Bottom Tab */
        @media (max-width: 767px) {
            .action-btns {
                display: none;
            }
            .mobile-tabs {
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                background-color: #fff;
                border-top: 1px solid #ccc;
                padding: 10px 0;
                box-shadow: 0 -1px 5px rgba(0, 0, 0, 0.1);
            }
            .mobile-tabs .tab-button {
                text-align: center;
                font-size: 0.75rem;
                padding: 8px 0;
                color: #343a40; /* Dark gray color */
                text-decoration: none;
            }
            .mobile-tabs .tab-button i {
                font-size: 1.6rem;
                margin-bottom: 5px;
            }
            .mobile-tabs .tab-button:hover {
                color: #28a745; /* Blue color on hover */
            }
        }

        /* Hide Admin Actions for Mobile (max-width 425px) */
        @media (max-width: 500px) {
            .action-btns {
                display: none !important;
            }
        }

        /* Admin Actions for Desktop and Tablet */
        @media (min-width: 768px) {
            .action-btns {
                display: block;
            }
        }
		
		
    .info-box {
        padding: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .info-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .icon {
        font-size: 4rem;
        margin-bottom: 15px;
    }

    .info-box h3 {
        font-size: 2rem;
        font-weight: 700;
    }

    .info-box h5 {
        font-size: 1.2rem;
        font-weight: 600;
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
    @media (max-width: 576px) {
        .icon {
            font-size: 2.5rem;
        }
        .info-box h5 {
            font-size: 1.1rem;
        }
    }
	       .card {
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



    </style>
</head>
<body>

<?php include 'header.php'; ?>
<div class="container">
	
	 <?php
    // Fetch total amounts
    $total_monthly_funds = $conn->query("SELECT SUM(amount) AS total FROM monthly_funds")->fetch_assoc()['total'] ?? 0;
    $total_major_funds = $conn->query("SELECT SUM(amount) AS total FROM major_monthly_funds")->fetch_assoc()['total'] ?? 0;
    $total_expenses = $conn->query("SELECT SUM(amount) AS total FROM monthly_debit")->fetch_assoc()['total'] ?? 0;
    $balance = $total_monthly_funds + $total_major_funds - $total_expenses;
    ?>

    <!-- Dashboard Summary -->
    <div class="container">
    <h1 class="text-center mb-4" style="padding: 5% 0; font-size: 2.5rem; font-weight: 700; color: #333;">Monthly Finance Overview</h1>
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

	
	
<!-- Admin Actions for Desktop and Tablet (Hidden on Small & Extra-Small Screens) -->
<h3 class="text-center mt-5 action-btns d-none d-md-block" style="padding: 5% 0; font-size: 2.5rem; font-weight: 700; color: #333;">Manage Finance</h3>
<div class="row g-4 d-none d-md-flex">
    <!-- Add Monthly Funds Card -->
    <div class="col-md-3 col-lg-3">
        <div class="card shadow-lg rounded-4 border-0" style="background: linear-gradient(135deg, #28a745, #218838); color: white; transition: transform 0.3s ease;">
            <div class="card-body text-center">
                <i class="fas fa-wallet icon mb-3" style="font-size: 4rem;"></i>
                <h5 class="fw-bold mb-3">Mthly Funds</h5>
                <a href="add_funds.php" class="btn btn-outline-light btn-custom">Go to Page</a>
            </div>
        </div>
    </div>

    <!-- Add Major Funds Card -->
    <div class="col-md-3 col-lg-3">
        <div class="card shadow-lg rounded-4 border-0" style="background: linear-gradient(135deg, #007bff, #0056b3); color: white; transition: transform 0.3s ease;">
            <div class="card-body text-center">
                <i class="fas fa-hand-holding-usd icon mb-3" style="font-size: 4rem;"></i>
                <h5 class="fw-bold mb-3">Major Funds</h5>
                <a href="add_major_funds.php" class="btn btn-outline-light btn-custom">Go to Page</a>
            </div>
        </div>
    </div>

    <!-- Add Expenses Card -->
    <div class="col-md-3 col-lg-3">
        <div class="card shadow-lg rounded-4 border-0" style="background: linear-gradient(135deg, #dc3545, #a71d2a); color: white; transition: transform 0.3s ease;">
            <div class="card-body text-center">
                <i class="fas fa-file-invoice-dollar icon mb-3" style="font-size: 4rem;"></i>
                <h5 class="fw-bold mb-3">Expenses</h5>
                <a href="add_expenses.php" class="btn btn-outline-light btn-custom">Go to Page</a>
            </div>
        </div>
    </div>

    <!-- Create Account Card -->
    <div class="col-md-3 col-lg-3">
        <div class="card shadow-lg rounded-4 border-0" style="background: linear-gradient(135deg, #ffc107, #d39e00); color: white; transition: transform 0.3s ease;">
            <div class="card-body text-center">
                <i class="fas fa-user-plus icon mb-3" style="font-size: 4rem;"></i>
                <h5 class="fw-bold mb-3">Create</h5>
                <a href="create_account.php" class="btn btn-outline-light btn-custom">Go to Page</a>
            </div>
        </div>
    </div>
</div>
<h2 class="text-center mb-4" style="padding: 5% 0; font-size: 2.5rem; font-weight: 700; color: #333;">Transaction History</h2>

 <!-- History -->
        <div class="col-12 col-sm-12 col-md-12" style="margin-bottom: 110px;">
            <div class="card shadow-lg rounded-4 border-0" style="background: linear-gradient(135deg, #ffc107, #d39e00); color: white; transition: transform 0.3s ease;">
                <div class="card-body text-center">
                    <h5 class="fw-bold mb-3">History</h5>
                    <a href="history.php" class="btn btn-outline-danger btn-lg">View Transaction History</a>
                </div>
            </div>
        </div>

    <!-- Mobile Bottom Tab -->
    <div class="mobile-tabs d-md-none text-center">
        <div class="container">
            <div class="row">
                <div class="col-3">
                    <a href="add_funds.php" class="tab-button">
                        <i class="fas fa-wallet"></i><br>
                        Monthly
                    </a>
                </div>
                <div class="col-3">
                    <a href="add_major_funds.php" class="tab-button">
                        <i class="fas fa-hand-holding-usd"></i><br>
                        Major
                    </a>
                </div>
                <div class="col-3">
                    <a href="add_expenses.php" class="tab-button">
                        <i class="fas fa-money-bill-wave"></i><br>
                        Expenses
                    </a>
                </div>
                <div class="col-3">
                    <a href="create_account.php" class="tab-button">
                        <i class="fas fa-user-plus"></i><br>
                        Account
                    </a>
                </div>
				
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
