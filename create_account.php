<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $account_name = $_POST['account_name'];

    // Insert data into accounts table
    $query = "INSERT INTO accounts (account_name)
              VALUES ('$account_name')";

    if ($conn->query($query) === TRUE) {
        $success_msg = "Account created successfully!";
    } else {
        $error_msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Arial', sans-serif;
        }

        .container {
            max-width: 500px;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }

        h2 {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
        }

        .alert {
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 8px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.12);
            border: 1px solid #ccc;
        }

        .btn-outline-success, .btn-outline-primary {
            width: 100%;
            padding: 12px;
            font-size: 1.1rem;
        }

        .btn-outline-success {
            margin-top: 15px;
        }

        .btn-outline-primary {
            margin-top: 20px;
            background-color: #007bff;
            color: #fff;
        }

        .btn-outline-primary:hover {
            background-color: #0056b3;
            color: #fff;
        }

        .btn-outline-success:hover {
            background-color: #28a745;
            color: #fff;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Create New Account</h2>

    <!-- Display success or error message -->
    <?php if (isset($success_msg)): ?>
        <div class="alert alert-success"><?= $success_msg ?></div>
    <?php elseif (isset($error_msg)): ?>
        <div class="alert alert-danger"><?= $error_msg ?></div>
    <?php endif; ?>

    <!-- Account Creation Form -->
    <form method="POST" action="create_account.php">
        <div class="mb-3">
            <label for="account_name" class="form-label">Account Name</label>
            <input type="text" class="form-control" id="account_name" name="account_name" required>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-outline-success">Create Account</button>
        </div>
    </form>

    <!-- Go Back Button -->
    <div class="text-center mt-4">
        <a href="admin_dashboard.php" class="btn btn-outline-primary">Go Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
