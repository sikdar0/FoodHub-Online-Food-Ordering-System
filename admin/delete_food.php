<?php
require '../db.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request.");
}

checkCsrf();

$id = (int)($_POST['id'] ?? 0);

$stmt = $conn->prepare(
    "UPDATE foods SET active = 0 WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

header("Location: dashboard.php");
exit;