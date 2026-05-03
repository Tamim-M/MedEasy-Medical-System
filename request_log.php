<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.html");
    exit();
}
include 'db_connect.php';

$logs = mysqli_query($conn, "SELECT * FROM requests ORDER BY request_date DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>MedEasy | Distribution Logs</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #34495e;
            font-family: 'Segoe UI', sans-serif;
            color: white;
            margin: 0;
        }

        .header {
            background: #2c3e50;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #41a85f;
        }

        .logo {
            color: #41a85f;
            font-weight: bold;
            font-size: 1.5rem;
            text-decoration: none;
        }

        .container {
            padding: 3rem 5%;
            max-width: 1200px;
            margin: auto;
        }

        .log-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            color: #2c3e50;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8f9fa;
            padding: 20px;
            text-align: left;
            color: #7f8c8d;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        td {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .pending {
            background: #f39c12;
            color: white;
        }

        .approved {
            background: #41a85f;
            color: white;
        }

        .btn {
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.85rem;
            color: white;
            font-weight: bold;
            display: inline-block;
            transition: 0.2s;
        }

        .btn-approve {
            background: #41a85f;
        }

        .btn-handover {
            background: #2c3e50;
        }

        .btn-cancel {
            background: #e66767;
        }

        .btn:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>
    <header class="header">
        <a href="admin_dashboard.php" class="logo">MedEasy</a>
        <div style="display: flex; gap: 20px;">
            <a href="admin_dashboard.php" style="color:white; text-decoration:none;">Medicine Queue</a>
            <a href="logout.php" style="color:#e66767; text-decoration:none; font-weight:bold;">Logout</a>
        </div>
    </header>

    <div class="container">
        <h2 style="margin-bottom: 2rem;"><i class="fas fa-history"></i> Medicine Distribution History</h2>

        <div class="log-card">
            <table>
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Recipient</th>
                        <th>Medicine</th>
                        <th>Reason/Need</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($logs) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($logs)): ?>
                            <tr>
                                <td style="color:#7f8c8d; font-size:0.85rem;">
                                    <?php echo date('M d, Y | H:i', strtotime($row['request_date'])); ?>
                                </td>
                                <td style="font-weight:bold;"><?php echo htmlspecialchars($row['recipient_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['medicine_name']); ?></td>

                                <td style="font-size: 0.85rem; color: #555; max-width: 250px; line-height: 1.4;">
                                    <i>"<?php echo htmlspecialchars($row['reason'] ?? 'No reason provided'); ?>"</i>
                                </td>

                                <td>
                                    <span class="badge <?php echo strtolower($row['status']); ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if ($row['status'] == 'Pending'): ?>
                                        <a href="update_request_status.php?id=<?php echo $row['id']; ?>&action=Approved"
                                            class="btn btn-approve">Approve</a>
                                    <?php elseif ($row['status'] == 'Approved'): ?>
                                        <a href="complete_request.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-handover">Hand Over</a>
                                    <?php endif; ?>

                                    <a href="cancel_request.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-cancel"
                                        onclick="return confirm('Reject this request?')">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 50px; color: #7f8c8d;">
                                No distribution requests found in the system.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>