<?php
require '../db.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    checkCsrf();

    $id = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    $allowed = [
        'Pending',
        'Preparing',
        'Delivered',
        'Cancelled'
    ];

    if (in_array($status, $allowed, true)) {

        $stmt = $conn->prepare(
            "UPDATE orders
             SET status = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "si",
            $status,
            $id
        );

        $stmt->execute();

        $_SESSION['status_success'] = true;
    }

    header("Location: orders.php");
    exit;
}

$success = $_SESSION['status_success'] ?? false;

unset($_SESSION['status_success']);

$result = $conn->query(
    "SELECT orders.*, users.name, users.email
     FROM orders
     JOIN users
     ON orders.user_id = users.id
     ORDER BY orders.id DESC"
);

include '../header.php';
?>

<div class="container">

    <h2 class="section-title">
        Manage Customer Orders
    </h2>

    <a href="dashboard.php" class="btn">
        Back to Dashboard
    </a>

    <br><br>

    <?php if ($success): ?>

        <div class="order-success">
            Order status updated successfully!
        </div>

    <?php endif; ?>

    <?php if ($result->num_rows === 0): ?>

        <p>No customer orders found.</p>

    <?php endif; ?>

    <?php while ($order = $result->fetch_assoc()): ?>

        <div class="order-card">

            <div class="order-heading">

                <h2>Order #<?= $order['id'] ?></h2>

                <span class="order-status <?= strtolower(e($order['status'])) ?>">

                    <?= e($order['status']) ?>

                </span>

            </div>

            <p>
                <strong>Customer:</strong>
                <?= e($order['name']) ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?= e($order['email']) ?>
            </p>

            <p>
                <strong>Address:</strong>
                <?= e($order['address']) ?>
            </p>

            <p>
                <strong>Order Date:</strong>
                <?= e($order['created_at']) ?>
            </p>

            <p>
                <strong>Payment:</strong>
                Cash on Delivery
            </p>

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

            <form method="POST"
                  class="status-form">

                <?php csrfField(); ?>

                <input type="hidden"
                       name="order_id"
                       value="<?= $order['id'] ?>">

                <label>Update Order Status</label>

                <select name="status">

                    <?php foreach ([
                        'Pending',
                        'Preparing',
                        'Delivered',
                        'Cancelled'
                    ] as $status): ?>

                        <option
                            value="<?= e($status) ?>"
                            <?= $status === $order['status']
                                ? 'selected' : '' ?>>

                            <?= e($status) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <button type="submit">
                    Update Status
                </button>

            </form>

        </div>

    <?php endwhile; ?>

</div>

<footer>
    <p>FoodHub | Admin Order Management</p>
</footer>

</body>
</html>