<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request");
}

checkCsrf();

$_SESSION = [];

session_destroy();

header("Location: login.php");
exit;