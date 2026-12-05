<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../connection.php");

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header("Location:login.php");
    exit;
}
