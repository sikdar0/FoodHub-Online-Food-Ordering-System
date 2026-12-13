<?php
require 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    checkCsrf();

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Enter valid name and email.";

    } elseif (strlen($password) < 8) {

        $error = "Password must be at least 8 characters.";

    } elseif ($password !== $confirm) {

        $error = "Passwords do not match.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {

            $error = "Email already registered.";

        } else {

            $hashed = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users
                (name, email, password)
                VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $name,
                $email,
                $hashed
            );

            $stmt->execute();

            header("Location: login.php?registered=1");
            exit;
        }
    }
}

include 'header.php';
?>

<div class="form-box">

    <h2>Create Account</h2>

    <p class="error">
        <?= e($error) ?>
    </p>

    <form method="POST">

        <?php csrfField(); ?>

        <label>Full Name</label>

        <input type="text"
               name="name"
               placeholder="Enter your full name"
               maxlength="100"
               required>

        <label>Email Address</label>

        <input type="email"
               name="email"
               placeholder="Enter your email"
               maxlength="100"
               required>

        <label>Password</label>

        <input type="password"
               name="password"
               placeholder="Minimum 8 characters"
               minlength="8"
               required>

        <label>Confirm Password</label>

        <input type="password"
               name="confirm_password"
               placeholder="Confirm your password"
               required>

        <button type="submit" style="width:100%">
            Register
        </button>

    </form>

    <br>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>