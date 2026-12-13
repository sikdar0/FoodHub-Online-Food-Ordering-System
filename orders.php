<?php
require 'db.php';

requireLogin();

$user_id = (int)$_SESSION['user_id'];

$success = $_SESSION['order_success'] ?? 0;

unset($_SESSION['order_success']);

$result = $conn->query(
    "SELECT * FROM orders
     WHERE user_id = $user_id
     ORDER BY id DESC"
);

include 'header.php';
?>

<div class="container">

    <h2 class="section-title">My Orders</h2>

    <?php if ($success): ?>

        <div class="order-success">

            <h2>✓ Order Placed Successfully!</h2>

            <p>
                Thank you for ordering from FoodHub.
            </p>

            <p>
                Your Order ID: #<?= (int)$success ?>
            </p>

        </div>

    <?php endif; ?>

    <?php if ($result->num_rows === 0): ?>

        <div class="empty-cart">

            <h2>No Orders Yet</h2>

            <p>You have not placed any order.</p>

            <a href="index.php#menu" class="btn">
                Order Food Now
            </a>

        </div>

    <?php endif; ?>

    <?php while ($order = $result->fetch_assoc()): ?>

        <div class="order-card">

            <div class="order-heading">

                <h2>
                    Order #<?= $order['id'] ?>
                </h2>

                <span class="order-status <?= strtolower(e($order['status'])) ?>">

                    <?= e($order['status']) ?>

                </span>

            </div>

            <p>
                <strong>Order Date:</strong>
                <?= e($order['created_at']) ?>
            </p>

            <p>
                <strong>Delivery Address:</strong>
                <?= e($order['address']) ?>
            </p>

            <p>
                <strong>Payment:</strong>
                Cash on Delivery
            </p>
            <?php include 'tracking.php'; ?>

            <br>

            <div class="table-wrap">

                <table>

                    <tr>
                        <th>Food</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>

                    <?php

                    $oid = (int)$order['id'];

                    $items = $conn->query(
                        "SELECT foods.name,
                                order_items.quantity,
                                order_items.price
                         FROM order_items
                         JOIN foods
                         ON foods.id = order_items.food_id
                         WHERE order_id = $oid"
                    );

                    while ($item = $items->fetch_assoc()):

                    ?>

                    <tr>

                        <td><?= e($item['name']) ?></td>

                        <td>৳<?= e($item['price']) ?></td>

                        <td><?= $item['quantity'] ?></td>

                        <td>

                            ৳<?= number_format(
                                $item['price'] *
                                $item['quantity'], 2
                            ) ?>

                        </td>

                    </tr>

                    <?php endwhile; ?>

                </table>

            </div>

            <h3 class="order-total">

                Total: ৳<?= e($order['total']) ?>

            </h3>
            <a href="invoice.php?id=<?= (int)$order['id'] ?>"
              class="btn blue-btn">

               View Invoice

             </a>

        </div>

    <?php endwhile; ?>

    <a href="index.php#menu" class="btn">
        Continue Shopping
    </a>

</div>

<footer>
    <p>FoodHub | Online Food Ordering System</p>
</footer>

</body>
</html>