<?php
require 'db.php';

requireLogin();

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$error = "";
$items = [];
$total = 0;

// Get food information
foreach ($_SESSION['cart'] as $id => $qty) {

    $id = (int)$id;

    $food = $conn->query(
        "SELECT * FROM foods
         WHERE id = $id AND active = 1"
    )->fetch_assoc();

    if (!$food) {
        unset($_SESSION['cart'][$id]);
        continue;
    }

    $food['quantity'] = $qty;
    $food['subtotal'] = $food['price'] * $qty;

    $total += $food['subtotal'];

    $items[] = $food;
}

if (empty($items)) {
    header("Location: cart.php");
    exit;
}

// Place order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    checkCsrf();

    $address = trim($_POST['address']);
    $user_id = (int)$_SESSION['user_id'];

    if ($address === '') {

        $error = "Please enter delivery address.";

    } else {

        $conn->begin_transaction();

        try {

            // Calculate current prices
            $total = 0;
            $orderItems = [];

            foreach ($_SESSION['cart'] as $id => $qty) {

                $id = (int)$id;
                $qty = (int)$qty;

                $food = $conn->query(
                    "SELECT * FROM foods
                     WHERE id = $id AND active = 1
                     FOR UPDATE"
                )->fetch_assoc();

                if (!$food || $qty < 1 || $qty > 99) {
                    throw new Exception("Invalid food item");
                }

                $price = $food['price'];

                $total += $price * $qty;

                $orderItems[] = [
                    $id,
                    $qty,
                    $price
                ];
            }

            // Insert order
            $stmt = $conn->prepare(
                "INSERT INTO orders
                (user_id, total, address)
                VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "ids",
                $user_id,
                $total,
                $address
            );

            $stmt->execute();

            $order_id = $conn->insert_id;

            // Insert order details
            $stmt = $conn->prepare(
                "INSERT INTO order_items
                (order_id, food_id, quantity, price)
                VALUES (?, ?, ?, ?)"
            );

            foreach ($orderItems as $item) {

                [$id, $qty, $price] = $item;

                $stmt->bind_param(
                    "iiid",
                    $order_id,
                    $id,
                    $qty,
                    $price
                );

                $stmt->execute();
            }

            $conn->commit();

            // Clear cart
            unset($_SESSION['cart']);

            $_SESSION['order_success'] = $order_id;

            header("Location: orders.php");
            exit;

        } catch (Throwable $ex) {

            $conn->rollback();

            $error = "Order failed. Please try again.";

        }
    }
}

include 'header.php';
?>

<div class="container">

    <h2 class="section-title">Checkout</h2>

    <div class="checkout-layout">

        <div class="checkout-details">

            <h2>Delivery Information</h2>

            <p class="error"><?= e($error) ?></p>

            <form method="POST">

                <?php csrfField(); ?>

                <label>Customer Name</label>

                <input type="text"
                       value="<?= e($_SESSION['name']) ?>"
                       readonly>

                <label>Delivery Address</label>

                <textarea name="address"
                          rows="5"
                          placeholder="Enter your full address"
                          required></textarea>

                <h3>Payment Method</h3>

                <div class="payment-option">
                    💵 Cash on Delivery
                </div>

                <p>
                    Pay when your food is delivered.
                </p>

                <br>

                <button type="submit"
                        class="checkout-btn"
                        onclick="return confirm('Confirm your order?')">

                    Place Order

                </button>

            </form>

        </div>

        <div class="order-summary">

            <h2>Order Summary</h2>

            <?php foreach ($items as $food): ?>

                <div class="summary-row">

                    <span>
                        <?= e($food['name']) ?>
                        × <?= $food['quantity'] ?>
                    </span>

                    <strong>
                        ৳<?= number_format(
                            $food['subtotal'], 2
                        ) ?>
                    </strong>

                </div>

            <?php endforeach; ?>

            <div class="summary-row">

                <span>Delivery Charge</span>

                <strong>Free</strong>

            </div>

            <hr>

            <div class="summary-row total-row">

                <strong>Total</strong>

                <strong>
                    ৳<?= number_format($total, 2) ?>
                </strong>

            </div>

            <a href="cart.php" class="btn">
                Back to Cart
            </a>

        </div>

    </div>

</div>

<footer>
    <p>FoodHub | Online Food Ordering System</p>
</footer>

</body>
</html>