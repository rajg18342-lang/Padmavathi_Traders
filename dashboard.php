<?php
include('config/db.php');
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Database Stats
$total_q = mysqli_query($conn, "SELECT COUNT(*) as t FROM products");
$total_count = mysqli_fetch_assoc($total_q)['t'];

$low_q = mysqli_query($conn, "SELECT COUNT(*) as l FROM products WHERE stock_qty <= 10");
$low_count = mysqli_fetch_assoc($low_q)['l'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Padmavathi Traders Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            background: #f0f2f5;
            min-height: 100vh;
        }

        /* Sidebar Design */
        .sidebar {
            width: 260px;
            background: #1a202c;
            color: white;
            position: fixed;
            height: 100%;
            padding: 20px;
            z-index: 100;
        }

        .sidebar h2 {
            color: #f6ad55;
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 1px solid #2d3748;
            padding-bottom: 10px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e0;
            padding: 20px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 30px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #2d3748;
            color: white;
            padding-left: 30px;
        }

        /* Main Content Area */
        .main-container {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 20px;
        }

        /* Professional Header */
        .top-header {
            background: white;
            padding: 15px 30px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        /* Banner - Full Width Fix */
        .banner-section {
            position: relative;
            /* Idhu mukhkiyam! Text-ah mela vekka */
            text-align: center;
            color: white;
        }

        .banner-img {
            width: 100%;
            height: 700px;
            /* Neenga height adjust pannikalaam */
            object-fit: cover;
            filter: brightness(70%);
            /* Background konjam dark-ah irundha dhaan ezhuthu nalla theriyum */
            border-radius: 15px;
        }

        .banner-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            /* Exact-ah center-la vekka */
        }

        .banner-text h1 {
            font-size: 45px;
            font-weight: bold;
            color: #f6ad55;
            /* Golden Yellow Color */
            text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.8);
            /* Ezhuthu gethu-va theriya shadow */
            letter-spacing: 2px;
        }
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.03);
            border-bottom: 4px solid #f6ad55;
        }

        .stat-card h3 {
            color: #718096;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .stat-card .value {
            font-size: 24px;
            font-weight: bold;
            color: #2d3748;
        }

        /* Inventory List Style */
        .inventory-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .inventory-section h2 {
            margin-bottom: 20px;
            color: #2d3748;
            font-size: 20px;
            border-left: 5px solid #e53e3e;
            padding-left: 15px;
        }

        .product-row {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #edf2f7;
            transition: 0.2s;
        }

        .product-row:hover {
            background: #f7fafc;
            transform: scale(1.01);
        }

        .product-row:last-child {
            border-bottom: none;
        }

        .product-img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            margin-right: 20px;
        }

        .product-info {
            flex-grow: 1;
        }

        .product-name {
            font-weight: bold;
            font-size: 17px;
            color: #2d3748;
        }

        .product-cat {
            color: #718096;
            font-size: 13px;
        }

        .product-price-stock {
            text-align: right;
        }

        .price {
            color: #e53e3e;
            font-weight: bold;
            font-size: 18px;
        }

        .stock {
            font-size: 13px;
            color: #48bb78;
            margin-top: 4px;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>💥 Pattasu Kadai </h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="inventory.php">📦 Inventory</a>
        <a href="billing.php">🧾 Billing</a>
        <a href="logout.php" style="margin-top: 50px; color: #fc8181;">🚪 Logout</a>
    </div>

    <div class="main-container">
        <div class="top-header">
            <h2 style="font-size: 18px; color: #4a5568;">Padmavathi Traders Admin Panel</h2>
            <div style="font-size: 14px; color: #718096;">
                <?php echo date('d-m-Y'); ?> | Welcome, Admin 👋
            </div>
        </div>
        <div class="banner-section">
            <img src="images/download.jpg" class="banner-img">
            <div class="banner-text">
                <h1>🌟 Padmavathi Traders 🌟</h1>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>TOTAL PRODUCTS</h3>
                <div class="value">
                    <?php echo $total_count; ?> Items
                </div>
            </div>
            <div class="stat-card" style="border-bottom-color: #e53e3e;">
                <h3>LOW STOCK</h3>
                <div class="value" style="color: #e53e3e;">
                    <?php echo $low_count; ?> Alerts
                </div>
            </div>
            <div class="stat-card" style="border-bottom-color: #3182ce;">
                <h3>TODAY SALES</h3>
                <div class="value">₹ 0.00</div>
            </div>
        </div>

        <div class="inventory-section">
            <h2>Current Stock List</h2>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM products");
            while ($row = mysqli_fetch_assoc($res)) {
                $icon = "https://img.icons8.com/color/96/firework.png"; // Default
                ?>
                <div class="product-row">
                    <img src="<?php echo $icon; ?>" class="product-img">
                    <div class="product-info">
                        <div class="product-name">
                            <?php echo $row['name']; ?>
                        </div>
                        <div class="product-cat">
                            <?php echo $row['category']; ?>
                        </div>
                    </div>
                    <div class="product-price-stock">
                        <div class="price">₹
                            <?php echo $row['price']; ?>
                        </div>
                        <div class="stock" style="<?php echo ($row['stock_qty'] <= 10) ? 'color: #e53e3e;' : ''; ?>">
                            In Stock:
                            <?php echo $row['stock_qty']; ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

</body>

</html>