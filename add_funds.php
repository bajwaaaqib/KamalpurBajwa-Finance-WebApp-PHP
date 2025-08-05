<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

$success_msg = $error_msg = "";

// Fetch all accounts for dropdown
$account_query = "SELECT id, account_name FROM accounts";
$account_result = $conn->query($account_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $name = $_POST['name'];
    $father_name = $_POST['father_name'];
    $amount = $_POST['amount'];
    $credit_account = $_POST['credit_account']; // Now storing ID instead of name

    // Insert into monthly_funds table using prepared statements
    $query = "INSERT INTO monthly_funds (date, name, father_name, amount, credit_account) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssdi", $date, $name, $father_name, $amount, $credit_account);

    if ($stmt->execute()) {
        $success_msg = "Monthly fund added successfully!";
    } else {
        $error_msg = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Monthly Funds</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .container {
            max-width: 500px; /* Reduced maximum width for a more compact design */
            margin-top: 50px;
        }

        .form-container {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for an elegant effect */
            padding: 30px;
            border-radius: 12px;
            background-color: #fff;
        }

        /* Center align the alert messages */
        .alert {
            margin-bottom: 20px;
        }

        /* Adjustments for mobile */
        @media (max-width: 576px) {
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }
        }

        /* Custom styling for form labels and inputs */
        .form-container label {
            font-weight: bold;
            color: #333;
        }

        /* Full-width buttons */
        .btn-outline-success, .btn-outline-primary {
            width: 100%;
            padding: 12px;
            font-size: 1.1rem;
        }

        /* Header style */
        h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>
<h2 class="text-center mb-4" style="padding: 5% 0;">Add Monthly Funds</h2>
<div class="container">
    <div class="form-container">
        <!-- Display success or error message inside the container -->
        <?php if ($success_msg): ?>
            <div class="alert alert-success text-center"><?= $success_msg ?></div>
        <?php elseif ($error_msg): ?>
            <div class="alert alert-danger text-center"><?= $error_msg ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date" value="<?= date('Y-m-d') ?>" required> <!-- Default to current date -->
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="mb-3">
                <label for="father_name" class="form-label">Father's Name</label>
                <input type="text" class="form-control" id="father_name" name="father_name" required>
            </div>

            <div class="mb-3">
                <label for="amount" class="form-label">Amount</label>
                <input type="number" class="form-control" id="amount" name="amount" required>
            </div>

            <div class="mb-3">
                <label for="credit_account" class="form-label">Credit Account</label>
                <select class="form-control" id="credit_account" name="credit_account" required>
                    <option value="" disabled selected>Select Credit Account</option>
                    <?php while ($account = $account_result->fetch_assoc()): ?>
                        <option value="<?= $account['id'] ?>"><?= $account['account_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-outline-success">Submit</button>
            </div>
        </form>

        <div class="text-center mt-4">
            <a href="admin_dashboard.php" class="btn btn-outline-primary">Go Back to Dashboard</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
