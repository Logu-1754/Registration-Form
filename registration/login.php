<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registration_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$phone = $_POST['phone'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND phone = ?");
$stmt->bind_param("ss", $email, $phone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "<h2>Login Successful! Welcome, " . htmlspecialchars($user['first_name']) . " 🎉</h2>";
    echo "<a href='index.html'>Go to Registration Page</a>";
} else {
    echo "<h2 style='color:red;'>Invalid Email or Phone Number!</h2>";
    echo "<a href='login.html'>Try Again</a>";
}

$stmt->close();
$conn->close();
?>
