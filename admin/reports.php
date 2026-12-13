<?php
require '../db.php';

requireAdmin();

// Total revenue
$revenue = $conn->query(
    "SELECT COALESCE(SUM(total), 0) AS total
     FROM orders
     WHERE status = 'Delivered'"
)->fetch_assoc()['total'];

// Total orders
$totalOrders = $conn->query(
    "SELECT COUNT(*) AS total FROM orders"
)->fetch_assoc()['total'];

// Delivered orders
$deliveredOrders = $conn->query(
    "SELECT COUNT(*) AS total
     FROM orders
     WHERE status = 'Delivered'"
)->fetch_assoc()['total'];

// Total food items sold
$totalSold = $conn->query(
    "SELECT COALESCE(SUM(order_items.quantity), 0)
     AS total
     FROM order_items
     JOIN orders
     ON orders.id = order_items.order_id
     WHERE orders.status = 'Delivered'"
)->fetch_assoc()['total'];

// Best selling foods
$popular = $conn->query(
    "SELECT foods.name,
            SUM(order_items.quantity) AS sold,
            SUM(order_items.quantity *
                order_items.price) AS revenue
     FROM order_items
     JOIN foods
     ON foods.id = order_items.food_id
     JOIN orders
     ON orders.id = order_items.order_id
     WHERE orders.status = 'Delivered'
     GROUP BY foods.id, foods.name
     ORDER BY sold DESC"
);

$foodStats = $popular->fetch_all(MYSQLI_ASSOC);

$maxSold = max(
    1,
    ...array_map(
        function($item) {
            return (int)$item['sold'];
        },
        $foodStats
    )
);

// Daily revenue
$daily = $conn->query(
    "SELECT DATE(created_at) AS sales_date,
            COUNT(*) AS total_orders,
            SUM(total) AS revenue
     FROM orders
     WHERE status = 'Delivered'
     GROUP BY DATE(created_at)
     ORDER BY sales_date DESC"
);

include '../header.php';
?>

<div class="container">

    <h2 class="section-title">
        Sales Report & Analytics
    </h2>

    <div class="admin-stats">

        <div class="stat-card">

            <h3>Total Revenue</h3>

            <h2>
                ৳<?= number_format($revenue, 2) ?>
            </h2>

        </div>

        <div class="stat-card">

            <h3>Total Orders</h3>

            <h2><?= $totalOrders ?></h2>

        </div>

        <div class="stat-card">

            <h3>Delivered Orders</h3>

            <h2><?= $deliveredOrders ?></h2>

        </div>

        <div class="stat-card">

            <h3>Food Items Sold</h3>

            <h2><?= $totalSold ?></h2>

        </div>

    </div>

    <div class="report-card">

        <h2>Best Selling Foods</h2>

        <?php if (empty($foodStats)): ?>

            <p>No completed sales yet.</p>

        <?php endif; ?>

        <?php foreach ($foodStats as $item): ?>

            <div class="sales-item">

                <div class="sales-label">

                    <strong>
                        <?= e($item['name']) ?>
                    </strong>

                    <span>
                        <?= $item['sold'] ?> sold
                    </span>

                </div>

                <div class="sales-track">

                    <div class="sales-bar"
                         style="width:<?= ($item['sold'] / $maxSold) * 100 ?>%">
                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <div class="report-card">

        <h2>Revenue by Food</h2>

        <div class="table-wrap">

            <table>

                <tr>
                    <th>Food Name</th>
                    <th>Quantity Sold</th>
                    <th>Revenue</th>
                </tr>

                <?php foreach ($foodStats as $item): ?>

                    <tr>

                        <td><?= e($item['name']) ?></td>

                        <td><?= $item['sold'] ?></td>

                        <td>
                            ৳<?= number_format(
                                $item['revenue'], 2
                            ) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </table>

        </div>

    </div>

    <div class="report-card">

        <h2>Daily Sales by Order Date</h2>

        <div class="table-wrap">

            <table>

                <tr>
                    <th>Date</th>
                    <th>Delivered Orders</th>
                    <th>Revenue</th>
                </tr>

                <?php while ($day = $daily->fetch_assoc()): ?>

                    <tr>

                        <td><?= e($day['sales_date']) ?></td>

                        <td><?= $day['total_orders'] ?></td>

                        <td>
                            ৳<?= number_format(
                                $day['revenue'], 2
                            ) ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

            </table>

        </div>

    </div>

    <a href="dashboard.php" class="btn">
        Back to Dashboard
    </a>

    <button onclick="window.print()"
            class="blue-btn">

        Print Report

    </button>

</div>

<footer>
    <p>FoodHub | Sales Analytics</p>
</footer>

</body>
</html>