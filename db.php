<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$database = "foodhub";

mysqli_report(
    MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT
);

$conn = new mysqli(
    $host,
    $user,
    $password,
    $database
);

$conn->set_charset("utf8mb4");

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /foodhub/login.php");
        exit;
    }
}

function requireAdmin() {
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit("Access denied");
    }
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function csrfField() {
    echo '<input type="hidden" name="csrf" value="'
        . e($_SESSION['csrf']) . '">';
}

function checkCsrf() {
    if (!hash_equals(
        $_SESSION['csrf'],
        $_POST['csrf'] ?? ''
    )) {
        http_response_code(403);
        exit("Invalid request");
    }
}