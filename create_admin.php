<?php
include 'config.php'; // Include the database connection

// Admin credentials
$email = 'aaqib@gmail.com';
$password = 'aaqib';

// Hash the password before storing it in the database
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if admin already exists to avoid duplication
$query = "SELECT * FROM admin WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Admin already exists!";
} else {
    // Insert new admin into the database
    $insert_query = "INSERT INTO admin (email, password) VALUES (?, ?)";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("ss", $email, $hashed_password);

    if ($insert_stmt->execute()) {
        echo "Admin account created successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
<?php
include 'config.php'; // Include the database connection

// Admin credentials
$email = 'aaqib@gmail.com';
$password = 'aaqib';

// Hash the password before storing it in the database
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if admin already exists to avoid duplication
$query = "SELECT * FROM admin WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Admin already exists!";
} else {
    // Insert new admin into the database
    $insert_query = "INSERT INTO admin (email, password) VALUES (?, ?)";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("ss", $email, $hashed_password);

    if ($insert_stmt->execute()) {
        echo "Admin account created successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
