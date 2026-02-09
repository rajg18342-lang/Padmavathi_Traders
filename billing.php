<?php
include('config/db.php');
session_start();

// Security check
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$message = "";

// Generate Bill Logic
if (isset($_POST['create_bill'])) {
    $p_id = $_POST['product_id'];
    $qty = $_POST['qty'];

    // 1. Get Product Price and Current Stock
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id='$p_id'");
    $product = mysqli_fetch_assoc($res);

    if ($product) {
        if ($product['stock_qty'] >= $qty) {
            $total = $product['price'] * $qty;

            // 2. Insert into Sales Table
            $insert_query = "INSERT INTO sales (product_id, qty, total_amount, date) VALUES ('$p_id', '$qty', '$total', NOW())";

            if (mysqli_query($conn, $insert_query)) {
                // 3. Update (Reduce) Stock in Products Table
                mysqli_query($conn, "UPDATE products SET stock_qty = stock_qty - $qty WHERE id='$p_id'");
                $message = "<div style='color:green; padding:10px; background:#e0ffe0;'>Bill Created! Total: ₹$total</div>";
            }
        } else {
            $message = "<div style='color:red; padding:10px; background:#ffe0e0;'>Not enough stock! (Available: {$product['stock_qty']})</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Billing - Pattasu Kadai</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="sidebar">
        <h2>Pattasu Kadai</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="inventory.php">📦 Inventory</a>
        <a href="billing.php">🧾 Billing</a>
        <a href="logout.php" style="color: #ff4d4d;">🚪 Logout</a>
    </div>

    <div class="main-content">
        <h2>🧾 Billing System</h2>
        <?php echo $message; ?>

        <div class="form-container">
            <h3>New Sale</h3>
            <form action="billing.php" method="POST">
                <select name="product_id" required style="padding: 10px; width: 250px;">
                    <option value="">-- Select Cracker --</option>
                    <?php
                    // Display only items with stock > 0
                    $products = mysqli_query($conn, "SELECT * FROM products WHERE stock_qty > 0");
                    while ($p = mysqli_fetch_assoc($products)) {
                        echo "<option value='{$p['id']}'>{$p['name']} - ₹{$p['price']} (Stock: {$p['stock_qty']})</option>";
                    }
                    ?>
                </select>
                <input type="number" name="qty" placeholder="Quantity" min="1" required style="width: 100px;">
                <button type="submit" name="create_bill" class="login-btn" style="width: 150px;">Generate Bill</button>
            </form>
        </div>

        <hr>

        <h3>Recent Sales History</h3>
        <table border="1" width="100%" cellpadding="10"
            style="background: white; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background: #333; color: white;">
                    <th>Bill ID</th>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Total Amount</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Join query to get product name from products table
                $sales_query = "SELECT sales.id, products.name, sales.qty, sales.total_amount, sales.date 
                                FROM sales 
                                JOIN products ON sales.product_id = products.id 
                                ORDER BY sales.id DESC";
                $sales_res = mysqli_query($conn, $sales_query);

                if (mysqli_num_rows($sales_res) > 0) {
                    while ($s = mysqli_fetch_assoc($sales_res)) {
                        echo "<tr>
                                <td>{$s['id']}</td>
                                <td>{$s['name']}</td>
                                <td>{$s['qty']}</td>
                                <td>₹{$s['total_amount']}</td>
                                <td>{$s['date']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>No sales yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>