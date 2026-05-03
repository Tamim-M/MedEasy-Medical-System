<?php
include 'db_connect.php';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

$query = "SELECT medicine_name, category, SUM(quantity) as total_qty 
          FROM medicines 
          WHERE status='verified' 
          AND (medicine_name LIKE '%$search%' OR category LIKE '%$search%')
          GROUP BY medicine_name, category";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>MedEasy | Available Medicine</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #41a85f;
            --bg: #34495e;
            --card-bg: #ffffff;
            --text: #2c3e50;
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

        .container {
            padding: 3rem 5%;
            max-width: 1200px;
            margin: auto;
        }

        .search-box {
            margin-bottom: 30px;
            display: flex;
            gap: 10px;
            max-width: 600px;
        }

        .search-input {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            border: none;
            font-size: 1rem;
        }

        .search-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .inventory-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .stock-card {
            background: var(--card-bg);
            color: var(--text);
            padding: 25px;
            border-radius: 12px;
            border-top: 5px solid var(--primary);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
            transition: 0.3s;
        }

        .stock-card:hover {
            transform: translateY(-5px);
        }

        .qty-badge {
            background: #f1f2f6;
            padding: 10px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0;
        }

        .request-btn {
            display: block;
            width: 100%;
            text-align: center;
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .request-btn:hover {
            background: #358a4d;
        }
    </style>
</head>

<body>
    <header class="header">
        <a href="index.html" class="logo"><i class="fas fa-heart"></i> MedEasy</a>
        <a href="login.html" style="color: white; text-decoration: none; font-size: 0.9rem;">Admin Login</a>
    </header>

    <div class="container">
        <h2 style="margin-bottom: 25px;"><i class="fas fa-hand-holding-medical"></i> Request Medicine</h2>

        <form class="search-box" method="GET">
            <input type="text" name="search" class="search-input" placeholder="Search medicine..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="search-btn">Search</button>
        </form>

        <div class="inventory-grid">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="stock-card">
                        <span style="font-size: 0.75rem; color: #7f8c8d; font-weight: bold;"><?php echo strtoupper($row['category']); ?></span>
                        <h3 style="margin: 5px 0;"><?php echo htmlspecialchars($row['medicine_name']); ?></h3>
                        <div class="qty-badge">
                            <span>Stock:</span>
                            <span style="color: var(--primary); font-weight: bold;"><?php echo $row['total_qty']; ?> Units</span>
                        </div>
                        <a href="request_form.php?medicine=<?php echo urlencode($row['medicine_name']); ?>" class="request-btn">Request Now</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No verified medicines found matching your search.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>