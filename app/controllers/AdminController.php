<?php

class AdminController
{

    public function dashboard()
    {
        require_once '../config/db.php';

        // Get total products count
        $totalProducts = 0;
        $sql = "SELECT COUNT(*) AS count FROM items";
        $result = $conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $totalProducts = $row['count'];
        }

        // You can fetch other stats here later like total users, total orders, etc.

        // Send the data to the view
        require '../app/views/admin_dashboard.view.php';
    }


    public function manageProducts()
    {
        require_once __DIR__ . '/../models/Product.php';
        $productModel = new Product();

        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $tasting_notes = $_POST['tasting_notes'] ?? '';
            $shipping_returns = $_POST['shipping_returns'] ?? '';
            $roast_date = $_POST['roast_date'] ?? null;
            $image_path = '';

            // Handle image upload
            if (!empty($_FILES['image']['name'])) {
                $upload_dir = __DIR__ . '/../../assets/images/uploads/'; // absolute path
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $image_name = time() . '_' . basename($_FILES["image"]["name"]);
                $target_file = $upload_dir . $image_name;

                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image_path = '/assets/images/uploads/' . $image_name;
                } else {
                    die('Image upload failed.');
                }
            }


            // Add product to DB
            $productModel->addProduct($name, $description, $price, $tasting_notes, $shipping_returns, $roast_date, $image_path);

            // Redirect to avoid form resubmission
            header("Location: manage_products.php");
            exit;
        }

        // Fetch all products
        $products = $productModel->getAllProducts();

        // Include the view
        include '../app/views/manage_products.view.php';
    }

    public function deleteProduct()
    {
        require_once __DIR__ . '/../models/Product.php';
        $productModel = new Product();

        if (isset($_GET['id'])) {
            $productModel->deleteProduct($_GET['id']);
        }

        header("Location: manage_products.php");
        exit;
    }

    public function editProduct()
    {
        require_once __DIR__ . '/../models/Product.php';
        $productModel = new Product();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $tasting_notes = $_POST['tasting_notes'];
            $shipping_returns = $_POST['shipping_returns'];
            $roast_date = $_POST['roast_date'];
            $image_path = null;

            // Optional: handle image upload
            if (!empty($_FILES['image']['name'])) {
                $upload_dir = __DIR__ . '/../../assets/images/uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $image_name = time() . '_' . basename($_FILES["image"]["name"]);
                $target_file = $upload_dir . $image_name;

                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image_path = '/assets/images/uploads/' . $image_name;
                }
            }

            $productModel->updateProduct($id, $name, $description, $price, $tasting_notes, $shipping_returns, $roast_date, $image_path);
            header("Location: manage_products.php");
            exit;
        }

        if (isset($_GET['id'])) {
            $product = $productModel->getProductById($_GET['id']);
            include '../app/views/edit_products.view.php';
        }
    }


    public function manageUsers()
    {
        include '../app/views/manage_users.view.php';
    }

    public function viewOrders()
    {
        include '../app/views/view_orders.view.php';
    }

}
