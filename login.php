<?php
require 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    checkCsrf();

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify(
        $password,
        $user['password']
    )) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {

            header("Location: admin/dashboard.php");

        } else {

            header("Location: index.php");

        }

        exit;

    } else {

        $error = "Invalid email or password.";
    }
}

include 'header.php';
?>

<div class="form-box">

    <h2>Customer Login</h2>

    <?php if (isset($_GET['registered'])): ?>

        <p class="success">
            Registration successful! Please login.
        </p>

    <?php endif; ?>

    <p class="error">
        <?= e($error) ?>
    </p>

    <form method="POST">

        <?php csrfField(); ?>

        <label>Email Address</label>

        <input type="email"
               name="email"
               placeholder="Enter your email"
               required>

        <label>Password</label>

        <input type="password"
               name="password"
               placeholder="Enter your password"
               required>

        <button type="submit" style="width:100%">
            Login
        </button>

    </form>

    <br>

    <p>
        Don't have an account?
        <a href="register.php">Register</a>
    </p>

</div>

</body>
</html>