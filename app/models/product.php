<?php

class Product
{
    private $conn;

    public function __construct()
    {
        require __DIR__ . '/../../config/db.php';
        $this->conn = $conn;
    }

    public function getAllProducts()
    {
        $result = $this->conn->query("SELECT * FROM items ORDER BY ItemID DESC");
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        return $products;
    }

    public function addProduct($name, $description, $price, $tastingNotes, $shippingReturns, $roastDate, $imagePath)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO items (Name, Description, Price, TastingNotes, ShippingAndReturns, RoastDates, Image)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("ssdssss", $name, $description, $price, $tastingNotes, $shippingReturns, $roastDate, $imagePath);
        $stmt->execute();
    }

    public function deleteProduct($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM items WHERE ItemID = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getProductById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM items WHERE ItemID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function updateProduct($id, $name, $description, $price, $tastingNotes, $shippingReturns, $roastDate, $imagePath = null)
    {
        if ($imagePath) {
            $stmt = $this->conn->prepare("
            UPDATE items SET Name=?, Description=?, Price=?, TastingNotes=?, ShippingAndReturns=?, RoastDates=?, Image=?
            WHERE ItemID=?
        ");
            $stmt->bind_param("ssdssssi", $name, $description, $price, $tastingNotes, $shippingReturns, $roastDate, $imagePath, $id);
        } else {
            $stmt = $this->conn->prepare("
            UPDATE items SET Name=?, Description=?, Price=?, TastingNotes=?, ShippingAndReturns=?, RoastDates=?
            WHERE ItemID=?
        ");
            $stmt->bind_param("ssdsssi", $name, $description, $price, $tastingNotes, $shippingReturns, $roastDate, $id);
        }

        return $stmt->execute();
    }

}
