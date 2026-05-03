<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $med_name = mysqli_real_escape_string($conn, $_POST['medicine_name']);
    $req_qty = intval($_POST['request_quantity']);
    $recipient = mysqli_real_escape_string($conn, $_POST['recipient_name']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    $check_sql = "SELECT SUM(quantity) as total FROM medicines WHERE medicine_name='$med_name' AND status='verified'";
    $res = mysqli_query($conn, $check_sql);
    $data = mysqli_fetch_assoc($res);

    if ($data['total'] >= $req_qty) {
        $update_sql = "UPDATE medicines SET quantity = quantity - $req_qty 
                       WHERE medicine_name='$med_name' AND status='verified' AND quantity >= $req_qty 
                       LIMIT 1";

        if (mysqli_query($conn, $update_sql)) {
            $log_sql = "INSERT INTO requests (recipient_name, medicine_name, quantity_taken, status, reason) 
                        VALUES ('$recipient', '$med_name', $req_qty, 'Pending', '$reason')";
            mysqli_query($conn, $log_sql);

            mysqli_query($conn, "DELETE FROM medicines WHERE quantity <= 0");

            echo "<script>alert('Success! Request recorded. You can track status using your name.'); window.location.href='view_inventory.php';</script>";
        }
    } else {
        echo "<script>alert('Error: Not enough stock.'); window.location.href='view_inventory.php';</script>";
    }
}
