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
    $details = $_POST['details'];
    $amount = $_POST['amount'];
    $debit_account = $_POST['debit_account']; // Make sure this is an existing account ID

    // Verify if the selected debit account exists
    $check_account = $conn->prepare("SELECT id FROM accounts WHERE id = ?");
    $check_account->bind_param("i", $debit_account);
    $check_account->execute();
    $result = $check_account->get_result();

    if ($result->num_rows == 0) {
        $error_msg = "Error: The selected debit account does not exist.";
    } else {
        // Insert data into monthly_debit table
        $stmt = $conn->prepare("INSERT INTO monthly_debit (date, details, amount, debit_account) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssdi", $date, $details, $amount, $debit_account);

        if ($stmt->execute()) {
            $success_msg = "Expense added successfully!";
        } else {
            $error_msg = "Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Expense</title>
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

        .btn-outline-danger, .btn-outline-primary {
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
    <h2 class="text-center mb-4">Add Expense</h2>

    <!-- Display success or error message -->
    <?php if (isset($success_msg)): ?>
        <div class="alert alert-success"><?= $success_msg ?></div>
    <?php elseif (isset($error_msg)): ?>
        <div class="alert alert-danger"><?= $error_msg ?></div>
    <?php endif; ?>

    <!-- Expense Form -->
    <form method="POST" action="add_expenses.php">
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date" value="<?= date('Y-m-d') ?>" required> <!-- Default to current date -->
        </div>

        <div class="mb-3">
            <label for="details" class="form-label">Details</label>
            <input type="text" class="form-control" id="details" name="details" required>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" class="form-control" id="amount" name="amount" required>
        </div>

        <!-- Account Selection Dropdown -->
        <div class="mb-3">
            <label for="debit_account" class="form-label">Debit Account</label>
            <select class="form-control" id="debit_account" name="debit_account" required>
                <option value="">Select Debit Account</option>
                <?php
                $accounts_query = "SELECT id, account_name FROM accounts";
                $accounts_result = $conn->query($accounts_query);
                while ($row = $accounts_result->fetch_assoc()) {
                    echo "<option value='" . $row['id'] . "'>" . $row['account_name'] . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-outline-danger">Add Expense</button>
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
