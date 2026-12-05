<?php
include("../connection.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("DELETE FROM services WHERE id=$id");
    header("location:delete_page.php");
}


