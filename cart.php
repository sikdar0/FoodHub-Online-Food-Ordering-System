<?php
require 'db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Cart operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    checkCsrf();

    $id = (int)($_POST['food_id'] ?? 0);

    // Add food to cart
    if (isset($_POST['add'])) {

        $food = $conn->query(
            "SELECT id FROM foods
             WHERE id = $id AND active = 1"
        )->fetch_assoc();

        if ($food) {
            $_SESSION['cart'][$id] = min(
                99,
                ($_SESSION['cart'][$id] ?? 0) + 1
            );
        }
    }

    // Increase quantity
    if (isset($_POST['increase'])) {

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = min(
                99,
                $_SESSION['cart'][$id] + 1
            );
        }
    }

    // Decrease quantity
    if (isset($_POST['decrease'])) {

        if (isset($_SESSION['cart'][$id])) {

            $_SESSION['cart'][$id]--;

            if ($_SESSION['cart'][$id] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        }
    }

    // Remove food
    if (isset($_POST['remove'])) {
        unset($_SESSION['cart'][$id]);
    }

    // Clear all items
    if (isset($_POST['clear'])) {
        $_SESSION['cart'] = [];
    }

    header("Location: cart.php");
    exit;
}

// Remove unavailable foods
$items = [];
$total = 0;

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

include 'header.php';
?>

<div class="container">

    <h2 class="section-title">
        Your Shopping Cart
    </h2>

    <?php if (empty($items)): ?>

        <div class="empty-cart">

            <h2>🛒 Your cart is empty!</h2>

            <p>Add your favourite foods to the cart.</p>

            <a href="index.php#menu" class="btn">
                Explore Menu
            </a>

        </div>

    <?php else: ?>

        <div class="cart-layout">

            <div class="cart-items">

                <?php foreach ($items as $food): ?>

                    <div class="cart-item">

                        <img
                            src="<?= e($food['image']) ?>"
                            alt="<?= e($food['name']) ?>"
                        >

                        <div class="cart-info">

                            <h3><?= e($food['name']) ?></h3>

                            <p class="price">
                                ৳<?= e($food['price']) ?>
                            </p>

                            <form method="POST"
                                  class="quantity-form">

                                <?php csrfField(); ?>

                                <input type="hidden"
                                       name="food_id"
                                       value="<?= (int)$food['id'] ?>">

                                <button name="decrease">
                                    −
                                </button>

                                <strong>
                                    <?= $food['quantity'] ?>
                                </strong>

                                <button name="increase">
                                    +
                                </button>

                                <button name="remove"
                                        class="remove-btn">
                                    Remove
                                </button>

                            </form>

                        </div>

                        <strong class="cart-subtotal">

                            ৳<?= number_format(
                                $food['subtotal'], 2
                            ) ?>

                        </strong>

                    </div>

                <?php endforeach; ?>

                <a href="index.php#menu" class="btn">
                    Continue Shopping
                </a>

                <form method="POST" class="inline">

                    <?php csrfField(); ?>

                    <button name="clear"
                            class="remove-btn"
                            onclick="return confirm('Clear cart?')">

                        Clear Cart

                    </button>

                </form>

            </div>

            <div class="order-summary">

                <h2>Order Summary</h2>

                <div class="summary-row">

                    <span>Total Items</span>

                    <strong>
                        <?= array_sum($_SESSION['cart']) ?>
                    </strong>

                </div>

                <div class="summary-row">

                    <span>Subtotal</span>

                    <strong>
                        ৳<?= number_format($total, 2) ?>
                    </strong>

                </div>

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

                <a href="checkout.php"
                   class="btn checkout-btn">

                    Proceed to Checkout

                </a>

            </div>

        </div>

    <?php endif; ?>

</div>

<footer>
    <p>FoodHub | Online Food Ordering System</p>
</footer>

</body>
</html>