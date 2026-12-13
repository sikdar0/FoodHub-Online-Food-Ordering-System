<?php
require 'db.php';

requireLogin();

$user_id = (int)$_SESSION['user_id'];

$error = "";
$success = "";

// Get user information
$stmt = $conn->prepare(
    "SELECT id, name, email, role
     FROM users WHERE id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    exit("User not found.");
}

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    checkCsrf();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' ||
        strlen($name) > 100 ||
        strlen($email) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter valid information.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id FROM users
             WHERE email = ? AND id != ?"
        );

        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {

            $error = "Email already exists.";

        } else {

            $stmt = $conn->prepare(
                "UPDATE users
                 SET name = ?, email = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "ssi",
                $name,
                $email,
                $user_id
            );

            $stmt->execute();

            $_SESSION['name'] = $name;

            $user['name'] = $name;
            $user['email'] = $email;

            $success = "Profile updated successfully!";
        }
    }
}

// Count orders
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM orders WHERE user_id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$totalOrders = $stmt->get_result()
                    ->fetch_assoc()['total'];

include 'header.php';
?>

<div class="container">

    <h2 class="section-title">
        My Profile
    </h2>

    <div class="profile-layout">

        <div class="profile-card">

            <div class="profile-avatar">
                👤
            </div>

            <h2><?= e($user['name']) ?></h2>

            <p><?= e($user['email']) ?></p>

            <span class="profile-role">
                <?= e(ucfirst($user['role'])) ?>
            </span>

            <hr>

            <h3>Total Orders</h3>

            <h1><?= $totalOrders ?></h1>

            <a href="orders.php" class="btn">
                View My Orders
            </a>

        </div>

        <div class="profile-edit">

            <h2>Edit Profile</h2>

            <p class="error">
                <?= e($error) ?>
            </p>

            <p class="success">
                <?= e($success) ?>
            </p>

            <form method="POST">

                <?php csrfField(); ?>

                <label>Full Name</label>

                <input type="text"
                       name="name"
                       maxlength="100"
                       value="<?= e($user['name']) ?>"
                       required>

                <label>Email Address</label>

                <input type="email"
                       name="email"
                       maxlength="100"
                       value="<?= e($user['email']) ?>"
                       required>

                <label>Account Type</label>

                <input type="text"
                       value="<?= e(ucfirst($user['role'])) ?>"
                       readonly>

                <button type="submit"
                        class="checkout-btn">

                    Save Changes

                </button>

            </form>

        </div>

    </div>

</div>

<footer>
    <p>FoodHub | Online Food Ordering System</p>
</footer>

</body>
</html>