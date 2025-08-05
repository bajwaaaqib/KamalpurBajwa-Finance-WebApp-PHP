<?php
$current_date = date('l, F j, Y'); // Example: Monday, January 1, 2025
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KAMALPUR BAJWA ITEHAD COMMITTEE - Dashboard Summary</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap 5 JavaScript (Required for Collapse) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }

        /* Custom styling for navbar */
        .navbar {
            background: linear-gradient(135deg, #007bff, #6c757d); /* Gradient Background */
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Bottom shadow */
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 20px;
           
        }

        .navbar-nav .nav-item .nav-link {
            transition: all 0.3s ease; /* Smooth transition */
            color: white !important;
            font-weight: 600;
        }

        .navbar-nav .nav-item .nav-link:hover {
            color: #f8f9fa; /* Light color on hover */
            background-color: #0056b3;
            border-radius: 5px;
        }

        .navbar-brand {
            font-size: 1.75rem;
            font-weight: bold;
			color: white;
        }

        .container-fluid {
            padding-left: 2%;
            padding-right: 2%;
        }

        /* Styling for the current date display */
        .current-date {
           
            color: #808080;
            padding: 5px 10px;
            font-size: 1.2rem;
           
            margin: 10px 0;
            font-weight: 600;
        }

        /* Media queries for responsive design */
        @media (max-width: 1024px) {
            header h1 {
                font-size: 3.5rem;
            }
        }

        @media (max-width: 992px) {
            header h1 {
                font-size: 2.5rem;
            }
            header h3 {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 1024px) {
            header h1 {
                font-size: 2rem;
            }
            header h3 {
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            header h1 {
                font-size: 1.5rem;
            }
            header h3 {
                font-size: 0.9rem;
            }
        }

        /* Navbar toggle button customization */
       

    </style>
</head>
<body>



<!-- Bootstrap Navbar Section -->
<nav class="navbar navbar-expand-lg navbar-light container-fluid">
    <a class="navbar-brand" href="index.php">KAMALPUR BAJWA</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="monthly_funds_report.php">Monthly Funds</a></li>
            <li class="nav-item"><a class="nav-link" href="major_funds_report.php">Major Funds</a></li>
            <li class="nav-item"><a class="nav-link" href="expenses_report.php">Monthly Expenses</a></li>
            <li class="nav-item"><a class="nav-link" href="credit_accounts_report.php">Credit Accounts</a></li>
            <li class="nav-item"><a class="nav-link" href="overview_report.php">Overview</a></li>
            <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>

            <?php if (isset($_SESSION['admin'])): ?>
                <!-- If logged in, show Logout button -->
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            <?php else: ?>
                <!-- If not logged in, show Login button -->
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<!-- Bootstrap JS (for mobile responsiveness) -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
