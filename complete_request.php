<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.html");
    exit();
}

include 'db_connect.php';

if (isset($_GET['id'])) {
    $request_id = intval($_GET['id']);

    $query = "SELECT medicine_name, quantity_taken FROM requests WHERE id = $request_id";
    $result = mysqli_query($conn, $query);
    $request_data = mysqli_fetch_assoc($result);

    if ($request_data) {
        $med_name = $request_data['medicine_name'];
        $qty = $request_data['quantity_taken'];

        
        $update_inventory = "UPDATE medicines 
                             SET quantity = quantity - $qty 
                             WHERE medicine_name = '$med_name' 
                             AND status = 'verified' 
                             LIMIT 1";

        if (mysqli_query($conn, $update_inventory)) {
            mysqli_query($conn, "UPDATE requests SET status = 'Completed' WHERE id = $request_id");
            header("Location: request_log.php?msg=success_handover");
        } else {
            echo "Error updating inventory: " . mysqli_error($conn);
        }
    }
}
