<?php
// includes/auth.php
session_start();

function requireRole($role)
{
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
        header("Location: /ebrew-cafe/public/login.php");
        exit();
    }
}
