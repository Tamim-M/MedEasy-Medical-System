<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.html");
    exit();
}
include 'db_connect.php';

$res = mysqli_query($conn, "SELECT COUNT(*) as total FROM medicines WHERE status='verified'");
$verified_total = mysqli_fetch_assoc($res)['total'];

$medicine_list = mysqli_query($conn, "SELECT * FROM medicines ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedEasy | Admin Operations</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>













        :root {
            --primary: #41a85f;
            --bg: #34495e;
            --card-bg: #ffffff;
            --text: #2c3e50;
            --danger: #e66767;
            --warning: #f39c12;
        }

        body {
            background-color: var(--bg);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            color: white;
        }

        .header {
            background: #2c3e50;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid var(--primary);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .logout-btn {
            background: var(--danger);
            padding: 6px 15px;
            border-radius: 5px;
            font-weight: bold;
        }

        .container {
            padding: 3rem 5%;
            max-width: 1200px;
            margin: auto;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--card-bg);
            color: var(--text);
            padding: 25px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        .stat-icon {
            background: var(--primary);
            color: white;
            width: 65px;
            height: 65px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .stat-val {
            font-size: 2.5rem;
            font-weight: bold;
            display: block;
            color: var(--bg);
        }

        .med-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .med-card {
            background: #fdfdfd;
            color: var(--text);
            border-radius: 12px;
            padding: 20px;
            border-top: 5px solid #bdc3c7;
            transition: transform 0.3s;
            position: relative;
        }

        .med-card:hover {
            transform: translateY(-5px);
        }

        .med-card.verified {
            border-top-color: var(--primary);
        }

        .med-card.available {
            border-top-color: var(--warning);
        }

        .cat-tag {
            font-size: 0.75rem;
            background: #ecf0f1;
            padding: 4px 10px;
            border-radius: 50px;
            color: #7f8c8d;
            font-weight: 600;
            text-transform: uppercase;
        }

        .dosage-text {
            color: var(--primary);
            font-weight: bold;
            font-size: 0.9rem;
            display: block;
            margin-top: -10px;
            margin-bottom: 15px;
        }

        .btn-group {
            margin-top: 20px;
            display: flex;
            gap: 12px;
        }

        .btn {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.9rem;
            transition: 0.2s;
        }

        .btn-app {
            background: var(--primary);
            color: white;
        }

        .btn-rej {
            background: var(--danger);
            color: white;
            flex: 0 0 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .expired-notice {
            color: var(--danger);
            font-weight: bold;
            font-size: 0.8rem;
            margin-top: 5px;
        }
    </style>
</head>

<body>

    <header class="header">
        <a href="admin_dashboard.php" class="logo">
            <i class="fas fa-heart"></i> MedEasy
        </a>
        <div class="nav-links">
            <a href="view_inventory.php"><i class="fas fa-warehouse"></i> Public View</a>
            <a href="request_log.php"><i class="fas fa-history"></i> Distribution Logs</a>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-check-double"></i></div>
                <div>
                    <span style="font-size: 0.85rem; color: #7f8c8d; font-weight: 600;">VERIFIED INVENTORY</span>
                    <span class="stat-val"><?php echo $verified_total; ?></span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--warning);"><i class="fas fa-satellite-dish"></i></div>
                <div>
                    <span style="font-size: 0.85rem; color: #7f8c8d; font-weight: 600;">SYSTEM STATUS</span>
                    <span style="color: var(--primary); font-weight: bold; font-size: 1.2rem;">● LIVE</span>
                </div>
            </div>
        </div>

        <h2 style="border-left: 5px solid var(--primary); padding-left: 15px; margin-bottom: 2rem;">
            <i class="fas fa-list-check"></i> Live Donations Queue
        </h2>

        <div class="med-grid">
            <?php
            while ($row = mysqli_fetch_assoc($medicine_list)):
                $today = date('Y-m-d');
                $is_expired = ($row['expiry_date'] < $today);
            ?>
                <div class="med-card <?php echo $row['status']; ?>"
                    style="<?php echo $is_expired ? 'border-top-color: var(--danger); background: #fff5f5;' : ''; ?>">

                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <div>
                            <h3 style="margin: 0; color: var(--bg);"><?php echo htmlspecialchars($row['medicine_name']); ?></h3>
                            <span class="dosage-text"><?php echo htmlspecialchars($row['dosage'] ?? 'No Dosage Info'); ?></span>
                        </div>
                        <span class="cat-tag"><?php echo htmlspecialchars($row['category']); ?></span>
                    </div>

                    <div style="font-size: 0.95rem; color: #576574;">
                        <p><i class="fas fa-box-open" style="color: var(--primary); width: 20px;"></i> Quantity: <strong><?php echo $row['quantity']; ?> Units</strong></p>

                        <p style="<?php echo $is_expired ? 'color: var(--danger); font-weight:bold;' : ''; ?>">
                            <i class="fas fa-hourglass-half" style="width: 20px;"></i>
                            Expiry: <strong><?php echo $row['expiry_date']; ?></strong>
                            <?php if ($is_expired) echo '<br><span class="expired-notice">⚠️ UNSAFE: EXPIRED</span>'; ?>
                        </p>
                    </div>

                    <div class="btn-group">
                        <?php if ($row['status'] !== 'verified' && !$is_expired): ?>
                            <a href="update_status.php?id=<?php echo $row['id']; ?>&action=approve" class="btn btn-app">Approve</a>
                        <?php elseif ($is_expired): ?>
                            <span class="btn" style="background:#ccc; color:#666; cursor:not-allowed;">Blocked</span>
                        <?php else: ?>
                            <span class="btn" style="background:#eee; color:#999; cursor:default;">Verified</span>
                        <?php endif; ?>

                        <a href="update_status.php?id=<?php echo $row['id']; ?>&action=reject" class="btn btn-rej"
                            onclick="return confirm('Are you sure you want to delete this donation?')">
                            <i class="fas fa-trash-can"></i>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>

</html>