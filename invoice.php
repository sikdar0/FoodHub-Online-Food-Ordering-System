<?php
require 'db.php';

requireLogin();

$id = (int)($_GET['id'] ?? 0);

$user_id = (int)$_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT orders.*, users.name, users.email
     FROM orders
     JOIN users
     ON orders.user_id = users.id
     WHERE orders.id = ?
     AND orders.user_id = ?"
);

$stmt->bind_param("ii", $id, $user_id);

$stmt->execute();

$order = $stmt->get_result()->fetch_assoc();

if (!$order) {

    http_response_code(404);

    exit("Invoice not found.");

}

$stmt = $conn->prepare(
    "SELECT foods.name,
            order_items.quantity,
            order_items.price
     FROM order_items
     JOIN foods
     ON foods.id = order_items.food_id
     WHERE order_items.order_id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$items = $stmt->get_result();

include 'header.php';
?>

<div class="container">

    <div class="invoice-box">

        <div class="invoice-header">

            <div>

                <h1>FoodHub</h1>

                <p>Online Food Ordering System</p>

            </div>

            <div>

                <h2>INVOICE</h2>

                <p>#INV-<?= str_pad(
                    $order['id'],
                    4,
                    '0',
                    STR_PAD_LEFT
                ) ?></p>

            </div>

        </div>

        <hr>

        <div class="invoice-details">

            <div>

                <h3>Billed To</h3>

                <p><?= e($order['name']) ?></p>

                <p><?= e($order['email']) ?></p>

                <p><?= e($order['address']) ?></p>

            </div>

            <div>

                <p>
                    <strong>Order ID:</strong>
                    #<?= $order['id'] ?>
                </p>

                <p>
                    <strong>Date:</strong>
                    <?= e($order['created_at']) ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <?= e($order['status']) ?>
                </p>

                <p>
                    <strong>Payment:</strong>
                    Cash on Delivery
                </p>

            </div>

        </div>

        <div class="table-wrap">

            <table>

                <tr>
                    <th>Food Item</th>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Amount</th>
                </tr>

                <?php while ($item = $items->fetch_assoc()): ?>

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

        <div class="invoice-total">

            <p>Delivery Charge: Free</p>

            <h2>
                Grand Total:
                ৳<?= number_format(
                    $order['total'], 2
                ) ?>
            </h2>

        </div>

        <div class="invoice-thanks">

            <h3>Thank you for choosing FoodHub!</h3>

            <p>
                We appreciate your order.
            </p>

        </div>

    </div>

    <div class="invoice-actions">

        <button onclick="window.print()">

            Print / Save PDF

        </button>

        <a href="orders.php" class="btn blue-btn">

            Back to My Orders

        </a>

    </div>

</div>

</body>
</html>