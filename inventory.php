<?php
include('config/db.php'); // Database connection
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Form submit aana data-va database-ku anupura logic
if (isset($_POST['add_product'])) {
    $name = $_POST['pname'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO products (name, category, price, stock_qty) VALUES ('$name', '$category', '$price', '$stock')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Product Added Successfully!');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Inventory - Pattasu Kadai</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="sidebar">
        <h2>Pattasu Kadai</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="inventory.php">📦 Inventory (Stock)</a>
        <a href="billing.php">🧾 Billing</a>
        <a href="logout.php" style="color: #ff4d4d;">🚪 Logout</a>
    </div>

    <div class="main-content">
        <h2>📦 Manage Inventory</h2>

        <div class="form-container">
            <h3>Add New Cracker</h3>
            <form action="inventory.php" method="POST">
                <input type="text" name="pname" placeholder="Item Name (e.g. Ground Wheel)" required>
                <input type="text" name="category" placeholder="Category">
                <input type="number" name="price" placeholder="Price" step="0.01" required>
                <input type="number" name="stock" placeholder="Stock Quantity" required>
                <button type="submit" name="add_product" class="login-btn">Add Item</button>
            </form>
        </div>

        <hr>

        <h3>Current Stock List</h3>
        <table border="1" width="100%" cellpadding="10" style="background: white; border-collapse: collapse;">
            <thead>
                <tr style="background: #333; color: white;">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM products");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['category']}</td>
                            <td>₹{$row['price']}</td>
                            <td>{$row['stock_qty']}</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>