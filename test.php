

<?php
include 'config.php';

$email = strtolower(trim($_POST['email']));
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE LOWER(email) = LOWER('$email')";
$result = $conn->query($sql);

if ($result && $result->num_rows === 1) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        echo "✅ Login successful!";
    } else {
        echo "❌ Invalid password!";
    }
} else {
    echo "❌ Email not found!";
}
?>
