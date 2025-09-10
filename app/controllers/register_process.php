<?php
require_once('../../config/db.php');
session_start();

// Check if all required fields are set
if (
    !isset($_POST['full_name']) ||
    !isset($_POST['email']) ||
    !isset($_POST['password'])
) {
    header("Location: ../../public/register.php?error=Missing+required+fields");
    exit();
}

$fullName = trim($_POST['full_name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : null;
$address = isset($_POST['address']) ? trim($_POST['address']) : null;

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../../public/register.php?error=Invalid+email+format");
    exit();
}

// Check if email already exists
$checkSql = "SELECT * FROM users WHERE Email = ?";
$checkStmt = $conn->prepare($checkSql);

if (!$checkStmt) {
    header("Location: ../../public/register.php?error=Database+error+on+email+check");
    exit();
}

$checkStmt->bind_param("s", $email);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows > 0) {
    header("Location: ../../public/register.php?error=Email+already+registered");
    $checkStmt->close();
    $conn->close();
    exit();
}
$checkStmt->close();

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert new user into database
$sql = "INSERT INTO users (FullName, Email, Phone, DeliveryAddress, Password, Role) VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    header("Location: ../../public/register.php?error=Database+error+on+registration");
    exit();
}

$defaultRole = "user"; // Default role on registration
$stmt->bind_param("ssssss", $fullName, $email, $phone, $address, $hashedPassword, $defaultRole);

if ($stmt->execute()) {
    header("Location: ../../public/login.php?register=success");
    exit();
} else {
    header("Location: ../../public/register.php?error=Could+not+register+user");
    exit();
}

$stmt->close();
$conn->close();
