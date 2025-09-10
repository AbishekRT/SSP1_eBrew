<?php
// File: public/admin/add_product.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../../config/db.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method.');
}

// Get form inputs
$name = $_POST['name'] ?? '';
$description = $_POST['description'] ?? '';
$price = $_POST['price'] ?? '';
$tasting_notes = $_POST['tasting_notes'] ?? '';
$shipping_returns = $_POST['shipping_returns'] ?? '';
$roast_date = $_POST['roast_date'] ?? null;
$image_path = '';

// Basic validation
if (empty($name) || empty($description) || empty($price)) {
    die('Required fields are missing.');
}

// Handle image upload if provided
if (!empty($_FILES['image']['name'])) {
    $upload_dir = '../../assets/images/uploads/';

    // Ensure directory exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $image_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $upload_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Save relative path to use in HTML later
        $image_path = '/assets/images/uploads/' . $image_name;
    } else {
        die('Image upload failed.');
    }
}

// Prepare SQL statement
$stmt = $conn->prepare("
    INSERT INTO items (Name, Description, Price, TastingNotes, ShippingAndReturns, RoastDates, Image)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("ssdssss", $name, $description, $price, $tasting_notes, $shipping_returns, $roast_date, $image_path);

// Execute and handle result
if ($stmt->execute()) {
    header("Location: manage_products.php");
    exit;
} else {
    die('Database error: ' . $stmt->error);
}
