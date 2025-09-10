<?php
require_once('../config/db.php');

// Handle POST (form submission)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $role = $_POST['role'];

    // Update password only if provided
    $passwordUpdate = '';
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $passwordUpdate = ", Password = '$password'";
    }

    $stmt = $conn->prepare("UPDATE users SET FullName = ?, Email = ?, Phone = ?, DeliveryAddress = ?, Role = ? $passwordUpdate WHERE UserID = ?");
    if ($passwordUpdate) {
        $stmt->bind_param("sssssi", $fullname, $email, $phone, $address, $role, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET FullName = ?, Email = ?, Phone = ?, DeliveryAddress = ?, Role = ? WHERE UserID = ?");
        $stmt->bind_param("sssssi", $fullname, $email, $phone, $address, $role, $id);
    }

    $stmt->execute();
    header("Location: manage_users.php");
    exit;
}

// Handle GET (display form)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE UserID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        die("User not found.");
    }

    include('../app/views/edit_users.view.php');
} else {
    die("No ID provided.");
}
