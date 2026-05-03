<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.html");
    exit();
}

include 'db_connect.php';

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = intval($_GET['id']);
    $action = mysqli_real_escape_string($conn, $_GET['action']);

    $allowed_actions = ['Pending', 'Approved', 'Cancelled', 'Completed'];

    if (in_array($action, $allowed_actions)) {
        $stmt = $conn->prepare("UPDATE requests SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $action, $id);

        if ($stmt->execute()) {
            header("Location: request_log.php?status=success");
            exit();
        } else {
            die("Database Error: Could not update status.");
        }
    } else {
        die("Invalid Action Requested.");
    }
} else {
    header("Location: request_log.php");
    exit();
}
