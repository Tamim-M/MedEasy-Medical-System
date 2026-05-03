<?php
include 'db_connect.php';

$search_name = isset($_POST['recipient_name']) ? mysqli_real_escape_string($conn, $_POST['recipient_name']) : '';

if (empty($search_name)) {
    header("Location: recipient_request_tracker_search.html"); 
    exit();
}

$query = "SELECT * FROM requests WHERE recipient_name = '$search_name' ORDER BY request_date DESC";
$result = mysqli_query($conn, $query);

$pending_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM requests WHERE recipient_name = '$search_name' AND status = 'Pending'"));
$approved_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM requests WHERE recipient_name = '$search_name' AND status = 'Approved'"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedEasy - My Requests</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>

    <header class="header dashboard-header">
        <div class="logo">MedEasy</div>
        <nav class="nav">
            <a href="view_inventory.php" class="browse-link">Browse Inventory</a>
            <span class="welcome-text">
                <?php echo htmlspecialchars($search_name); ?>
            </span>
            <a href="home.html" class="logout-link">Exit</a>
        </nav>
    </header>

    <main class="requests-container">
        <div class="requests-header">
            <h1>My Requests</h1>
            <p class="requests-subtitle">Track the status of your medical supply requests.</p>
        </div>

        <a href="view_inventory.php" class="request-new-btn">
            + Request New Item
        </a>

        <div class="status-cards-grid">
            <div class="status-card pending-card">
                <div class="card-icon"><i class="far fa-clock"></i></div>
                <p class="card-value">
                    <?php echo $pending_count; ?> Requests
                </p>
                <p class="card-label">Pending Approval</p>
            </div>

            <div class="status-card matched-card">
                <div class="card-icon"><i class="fas fa-check-circle"></i></div>
                <p class="card-value">
                    <?php echo $approved_count; ?> Requests
                </p>
                <p class="card-label">Matched & Approved</p>
            </div>

            <div class="status-card delivered-card">
                <div class="card-icon"><i class="fas fa-box-open"></i></div>
                <p class="card-value">Tracked</p>
                <p class="card-label">Active History</p>
            </div>
        </div>

        <div class="requests-table-wrapper">
            <table class="requests-table">
                <thead>
                    <tr>
                        <th>REQUESTED ITEM</th>
                        <th>DATE</th>
                        <th>QUANTITY</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($row['medicine_name']); ?>
                            <br><span class="item-category">Cat: Medical Supply</span>
                        </td>
                        <td>
                            <?php echo date('M d, Y', strtotime($row['request_date'])); ?>
                        </td>
                        <td>
                            <?php echo $row['quantity_taken']; ?> Units
                        </td>
                        <td>
                            <?php if($row['status'] == 'Pending'): ?>
                            <span class="status-tag awaiting">Awaiting Approval</span>
                            <?php else: ?>
                            <span class="status-tag matched">Approved - Ready for Pickup</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($row['status'] == 'Pending'): ?>
                            <a href="cancel_request_user.php?id=<?php echo $row['id']; ?>"
                                class="cancel-link">Cancel</a>
                            <?php else: ?>
                            <span style="color: #41a85f; font-size: 0.8rem;">Confirmed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 40px;">No requests found for this name.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="table-footer-note">Requests are typically processed within 48 hours. For urgent needs, contact
            support.</p>
    </main>
    <script src="main.js"></script>
</body>

</html>