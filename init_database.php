<?php
// 1️⃣ Connect to DB
require __DIR__ . '/config/db.php';

// 2️⃣ Drop existing tables (in reverse FK order)
$dropTables = [
    "DROP TABLE IF EXISTS order_items",
    "DROP TABLE IF EXISTS cart_items",
    "DROP TABLE IF EXISTS payments",
    "DROP TABLE IF EXISTS orders",
    "DROP TABLE IF EXISTS carts",
    "DROP TABLE IF EXISTS items",
    "DROP TABLE IF EXISTS users",
];

foreach ($dropTables as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "🗑️ Dropped table successfully.<br>";
    } else {
        echo "❌ Error dropping table: " . $conn->error . "<br>";
    }
}

// 3️⃣ Re-create the tables
$createTables = [

    "CREATE TABLE IF NOT EXISTS users (
        UserID INT AUTO_INCREMENT PRIMARY KEY,
        FullName VARCHAR(100)    NOT NULL,
        Email VARCHAR(100) UNIQUE NOT NULL,
        Phone VARCHAR(20),
        DeliveryAddress TEXT,
        Password VARCHAR(255)    NOT NULL,
        Role ENUM('customer','admin') DEFAULT 'customer'
    )",

    "CREATE TABLE IF NOT EXISTS items (
        ItemID INT AUTO_INCREMENT PRIMARY KEY,
        Name VARCHAR(100)     NOT NULL,
        Description TEXT,
        Price DECIMAL(10,2)   NOT NULL,
        TastingNotes TEXT,
        ShippingAndReturns TEXT,
        RoastDates DATE
    )",

    "CREATE TABLE IF NOT EXISTS carts (
        CartID INT AUTO_INCREMENT PRIMARY KEY,
        UserID INT      NOT NULL,
        FOREIGN KEY (UserID) REFERENCES users(UserID)
    )",

    "CREATE TABLE IF NOT EXISTS cart_items (
        CartID INT NOT NULL,
        ItemID INT NOT NULL,
        Quantity INT NOT NULL,
        PRIMARY KEY (CartID, ItemID),
        FOREIGN KEY (CartID) REFERENCES carts(CartID),
        FOREIGN KEY (ItemID) REFERENCES items(ItemID)
    )",

    "CREATE TABLE IF NOT EXISTS orders (
        OrderID INT AUTO_INCREMENT PRIMARY KEY,
        OrderDate DATETIME DEFAULT CURRENT_TIMESTAMP,
        SubTotal DECIMAL(10,2),
        UserID INT      NOT NULL,
        FOREIGN KEY (UserID) REFERENCES users(UserID)
    )",

    "CREATE TABLE IF NOT EXISTS order_items (
        OrderID INT NOT NULL,
        ItemID INT  NOT NULL,
        Quantity INT NOT NULL,
        PRIMARY KEY (OrderID, ItemID),
        FOREIGN KEY (OrderID) REFERENCES orders(OrderID),
        FOREIGN KEY (ItemID)  REFERENCES items(ItemID)
    )",

    "CREATE TABLE IF NOT EXISTS payments (
        PaymentID INT AUTO_INCREMENT PRIMARY KEY,
        PaymentDate DATETIME DEFAULT CURRENT_TIMESTAMP,
        PaymentStatus VARCHAR(50),
        PaymentAmount DECIMAL(10,2),
        OrderID INT       NOT NULL,
        FOREIGN KEY (OrderID) REFERENCES orders(OrderID)
    )",
];

foreach ($createTables as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "✅ Table created successfully.<br>";
    } else {
        echo "❌ Error creating table: " . $conn->error . "<br>";
    }
}

$conn->close();
