<?php

// Database connection details
include 'config.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Admin details
$email = "aaqibbajwa0@gmail.com";
$password = "AaQib123@";
$hashedPassword = password_hash($password, PASSWORD_DEFAULT); // Securely hashed

// SQL insert query
$sql = "INSERT INTO admin (email, password) VALUES ('$email', '$hashedPassword')";

// Run query
if ($conn->query($sql) === TRUE) {
    echo "New admin added successfully.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>
