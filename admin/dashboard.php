<?php
require '../db.php';

requireAdmin();

$foods = $conn->query(
    "SELECT COUNT(*) AS total
     FROM foods WHERE active = 1"
)->fetch_assoc()['total'];

$customers = $conn->query(
    "SELECT COUNT(*) AS total
     FROM users WHERE role = 'customer'"
)->fetch_assoc()['total'];

$orders = $conn->query(
    "SELECT COUNT(*) AS total FROM orders"
)->fetch_assoc()['total'];

$revenue = $conn->query(
    "SELECT COALESCE(SUM(total), 0) AS total
     FROM orders WHERE status = 'Delivered'"
)->fetch_assoc()['total'];

$result = $conn->query(
    "SELECT * FROM foods WHERE active = 1"
);

include '../header.php';
?>

<div class="container">

    <h1 class="section-title">
        Admin Dashboard
    </h1>

    <div class="admin-stats">

        <div class="stat-card">
            <h3>🍔 Total Foods</h3>
            <h2><?= $foods ?></h2>
        </div>

        <div class="stat-card">
            <h3>👥 Total Customers</h3>
            <h2><?= $customers ?></h2>
        </div>

        <div class="stat-card">
            <h3>🛒 Total Orders</h3>
            <h2><?= $orders ?></h2>
        </div>

        <div class="stat-card">
            <h3>💰 Delivered Revenue</h3>
            <h2>
                ৳<?= number_format($revenue, 2) ?>
            </h2>
        </div>

    </div>

    <div class="admin-actions">

        <a href="add_food.php" class="btn">
            + Add New Food
        </a>

        <a href="orders.php" class="btn blue-btn">
            Manage Orders
        </a>
        <a href="reports.php" class="btn blue-btn">
            Sales Report
        </a>

    </div>

    <h2 class="admin-title">
        Manage Food Menu
    </h2>

    <div class="table-wrap">

        <table>

            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Food Name</th>
                <th>Price</th>
                <th>Action</th>
            </tr>

            <?php while ($food = $result->fetch_assoc()): ?>

            <tr>

                <td><?= $food['id'] ?></td>

                <td>

                    <?php if (!empty($food['image'])): ?>

                        <img
                            src="<?= e($food['image']) ?>"
                            class="admin-food-img"
                            alt="<?= e($food['name']) ?>"
                        >

                    <?php else: ?>

                        🍽️

                    <?php endif; ?>

                </td>

                <td><?= e($food['name']) ?></td>

                <td>৳<?= e($food['price']) ?></td>

                <td>

                    <a class="btn blue-btn"
                       href="edit_food.php?id=<?= $food['id'] ?>">

                        Edit

                    </a>

                    <form method="POST"
                          action="delete_food.php"
                          class="inline">

                        <?php csrfField(); ?>

                        <input type="hidden"
                               name="id"
                               value="<?= $food['id'] ?>">

                        <button class="remove-btn"
                                onclick="return confirm('Delete this food?')">

                            Delete

                        </button>

                    </form>

                </td>

            </tr>

            <?php endwhile; ?>

        </table>

    </div>

</div>

<footer>
    <p>FoodHub | Admin Management System</p>
</footer>

</body>
</html>