<?php
$servername = "sql303.infinityfree.com";
$username = "if0_39316582";
$password = "bKB1K7TTb3iaG5M";
$dbname = "if0_39316582_kamalpur";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
