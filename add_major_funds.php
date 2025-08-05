<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $name = $_POST['name'];
    $father_name = $_POST['father_name'];
    $amount = $_POST['amount'];
    $credit_account_id = $_POST['credit_account']; // Now receiving account ID

    // Step 2: Insert into major_monthly_funds table
    $query = "INSERT INTO major_monthly_funds (date, name, father_name, amount, credit_account)
              VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssdi", $date, $name, $father_name, $amount, $credit_account_id);

    if ($stmt->execute()) {
        $success_msg = "Major fund added successfully!";
    } else {
        $error_msg = "Error: " . $stmt->error;
    }
}

// Fetch available accounts for dropdown
$accounts_query = "SELECT id, account_name FROM accounts";
$accounts_result = $conn->query($accounts_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Major Funds</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .container {
            max-width: 500px; /* Reduced max-width for a more compact design */
            margin-top: 50px;
        }

        .form-container {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for a clean look */
            padding: 30px;
            border-radius: 12px;
            background-color: #fff;
        }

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

        .btn-outline-success, .btn-outline-primary {
            width: 100%;
            padding: 12px;
            font-size: 1.1rem;
        }

        h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
        }

        .form-container label {
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Add Major Funds</h2>

    <!-- Display success or error message -->
    <?php if (isset($success_msg)): ?>
        <div class="alert alert-success"><?= $success_msg ?></div>
    <?php elseif (isset($error_msg)): ?>
        <div class="alert alert-danger"><?= $error_msg ?></div>
    <?php endif; ?>

    <!-- Major Funds Form -->
    <form method="POST" action="add_major_funds.php">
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
                <option value="">Select Credit Account</option>
                <?php while ($row = $accounts_result->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= $row['account_name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-outline-success">Add Major Fund</button>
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
