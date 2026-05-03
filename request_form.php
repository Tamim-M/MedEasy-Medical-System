<?php
include 'db_connect.php';
$medicine_name = isset($_GET['medicine']) ? htmlspecialchars($_GET['medicine']) : "Unknown Medicine";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>MedEasy | Request Form</title>
    <link rel="stylesheet" href="style.css">
</head>

<body style="background:#34495e; display:flex; justify-content:center; align-items:center; min-height:100vh;">
    <div style="background:white; padding:40px; border-radius:15px; width:450px;">
        <h2 style="color:#2c3e50;">Complete Request</h2>
        <p style="background:#f1f2f6; padding:10px; color:#41a85f; font-weight:bold;">Medicine: <?php echo $medicine_name; ?></p>

        <form action="process_request.php" method="POST">
            <input type="hidden" name="medicine_name" value="<?php echo $medicine_name; ?>">
            <div style="margin-bottom:15px;">
                <label>Your Full Name</label>
                <input type="text" name="recipient_name" required style="width:100%; padding:10px;">
            </div>
            <div style="margin-bottom:15px;">
                <label>Quantity</label>
                <input type="number" name="request_quantity" min="1" value="1" required style="width:100%; padding:10px;">
            </div>
            <div style="margin-bottom:15px;">
                <label>Reason for Need</label>
                <textarea name="reason" required style="width:100%; padding:10px; height:80px;"></textarea>
            </div>
            <button type="submit" style="width:100%; padding:15px; background:#41a85f; color:white; border:none; border-radius:5px;">Submit Request</button>
        </form>
    </div>
</body>

</html>