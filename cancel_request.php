<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    exit();
}
include 'db_connect.php';

$id = $_GET['id'];
$med_name = $_GET['med'];
$qty = $_GET['qty'];

$restock_sql = "UPDATE medicines SET quantity = quantity + $qty 
                WHERE medicine_name = '$med_name' AND status = 'verified' LIMIT 1";

if (mysqli_query($conn, $restock_sql)) {
    mysqli_query($conn, "DELETE FROM requests WHERE id = $id");
    header("Location: request_log.php?status=restocked");
} else {
    echo "Restock failed: " . mysqli_error($conn);
}
