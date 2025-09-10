<?php
require_once('../../config/db.php');
session_start();

if (!isset($_POST['email']) || !isset($_POST['password'])) {
    header("Location: ../../public/login.php?error=Missing+email+or+password");
    exit();
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE Email = ?";
$stmt = $conn->prepare($sql);

if ($stmt === false) { // ✅ Proper check
    header("Location: ../../public/login.php?error=Database+error");
    exit();
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['Password'])) {
        $_SESSION['UserID'] = $user['UserID'];
        $_SESSION['UserName'] = $user['FullName'];
        $_SESSION['UserEmail'] = $user['Email'];
        $_SESSION['UserRole'] = $user['Role'];

        if ($user['Role'] === 'admin') {
            header("Location: ../../public/admin_dashboard.php");
        } else {
            header("Location: ../../public/index.php");
        }
        exit();
    } else {
        header("Location: ../../public/login.php?error=Incorrect+password");
        exit();
    }
} else {
    header("Location: ../../public/login.php?error=Email+not+found");
    exit();
}

$stmt->close();
$conn->close();
?>