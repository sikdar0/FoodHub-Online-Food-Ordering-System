<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>FoodHub - Online Food Ordering</title>

    <link rel="stylesheet"
          href="/foodhub/style.css">
</head>

<body>

<nav>

    <a class="logo" href="/foodhub/index.php">
        🍴 FoodHub
    </a>

    <div class="nav-links">

        <a href="/foodhub/index.php">Home</a>

        <a href="/foodhub/index.php#menu">Menu</a>

        <a href="/foodhub/cart.php">
            Cart (<?= array_sum($_SESSION['cart'] ?? []) ?>)
        </a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <a href="/foodhub/orders.php">
                My Orders
            </a>
            <a href="/foodhub/profile.php">
                My Profile
            </a>

            <?php if ($_SESSION['role'] === 'admin'): ?>

                <a href="/foodhub/admin/dashboard.php">
                    Admin
                </a>

            <?php endif; ?>

            <form class="inline"
                  action="/foodhub/logout.php"
                  method="POST">

                <?php csrfField(); ?>

                <button type="submit">Logout</button>

            </form>

        <?php else: ?>

            <a href="/foodhub/login.php">Login</a>

            <a href="/foodhub/register.php">Register</a>

        <?php endif; ?>

    </div>

</nav>