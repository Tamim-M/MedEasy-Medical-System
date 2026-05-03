<?php
include 'db_connect.php';
$name = mysqli_real_escape_string($conn, $_POST['recipient_name']);

$query = "SELECT * FROM requests WHERE recipient_name = '$name' ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

echo "<body style='background:#34495e; color:white; font-family:sans-serif; text-align:center; padding-top:100px;'>";
if ($row) {
    echo "<h1>Request Found for: " . htmlspecialchars($row['recipient_name']) . "</h1>";
    echo "<h3>Medicine: " . htmlspecialchars($row['medicine_name']) . "</h3>";

    if ($row['status'] == 'Pending') {
        echo "<div style='background:#f39c12; padding:20px; display:inline-block; border-radius:10px;'>STATUS: PENDING - Please check back later.</div>";
    } else {
        echo "<div style='background:#41a85f; padding:20px; display:inline-block; border-radius:10px;'>STATUS: APPROVED! - You may now visit our center for pickup.</div>";
    }
} else {
    echo "<h1>No request found for that name.</h1>";
    echo "<p>Ensure you spelled it correctly.</p>";
}
echo "<br><br><a href='recipient_request_tracker.html' style='color:white;'>Try Again</a> | <a href='home.html' style='color:white;'>Home</a></body>";
