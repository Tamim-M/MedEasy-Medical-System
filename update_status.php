<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    exit("Unauthorized");
}

include 'db_connect.php';

$id = $_GET['id'];
$action = $_GET['action'];

if ($action == 'approve') {
    $sql = "UPDATE medicines SET status='verified' WHERE id=$id";
} else {
    $sql = "DELETE FROM medicines WHERE id=$id";
}

if (mysqli_query($conn, $sql)) {
    header("Location: admin_dashboard.php"); 
} else {
    echo "Error updating record: " . mysqli_error($conn);
}
