<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

$selected_staff = $_GET['staff_id'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Management | Digital Hair Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --soft-bg: #fdfaf7;
            --accent-gold: #c5a059;
            --text-main: #332d29;
            --soft-shadow: 0 10px 30px rgba(197, 160, 89, 0.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Space Grotesk', sans-serif; }

        body { 
            background: var(--soft-bg); 
            color: var(--text-main); 
            padding: 40px 20px;
        }

        .container { max-width: 1200px; margin: auto; }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 30px;
        }

        h2 { font-size: 2.2rem; letter-spacing: -1.5px; }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--accent-gold);
            font-weight: 700;
            transition: 0.3s;
        }

        .back-btn:hover { transform: translateX(-5px); }

        /* FILTER STYLING */
        .filter-card {
            background: white;
            padding: 20px 30px;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: var(--soft-shadow);
            display: flex;
            align-items: center;
            gap: 15px;
            border: 1px solid rgba(197, 160, 89, 0.1);
        }

        select {
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid #eee;
            background: #fafafa;
            font-size: 0.95rem;
            outline: none;
            cursor: pointer;
            min-width: 200px;
        }

        /* TABLE STYLING */
        .table-container {
            background: white;
            border-radius: 30px;
            padding: 20px;
            box-shadow: var(--soft-shadow);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 20px;
            background: #fafafa;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            color: #7a736e;
            border-bottom: 2px solid var(--soft-bg);
        }

        td {
            padding: 20px;
            border-bottom: 1px solid #f8f8f8;
            font-size: 0.95rem;
        }

        tr:last-child td { border-bottom: none; }

        tr:hover td { background: #fffcf7; }

        .customer-name { font-weight: 700; color: var(--text-main); }
        .style-tag { color: var(--accent-gold); font-weight: 500; }
        .date-info { color: #666; font-size: 0.85rem; line-height: 1.4; }

        /* BADGES */
        .badge {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
        }

        .pending { background: #fffbeb; color: #b45309; }
        .accepted { background: #f0fdf4; color: #15803d; }
        .rejected { background: #fef2f2; color: #b91c1c; }

        @media (max-width: 768px) {
            .header-section { flex-direction: column; align-items: flex-start; gap: 15px; }
            .table-container { overflow-x: auto; }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header-section">
        <div>
            <a href="admin_dashboard.php" class="back-btn">
                <i data-lucide="arrow-left" size="18"></i> Dashboard
            </a>
            <h2>Booking Overview</h2>
        </div>

        <div class="filter-card">
            <i data-lucide="filter" size="18" style="color: var(--accent-gold)"></i>
            <form method="GET">
                <select name="staff_id" onchange="this.form.submit()">
                    <option value="">All Stylists</option>
                    <?php
                    $staffs = $conn->query("SELECT * FROM users WHERE role='staff'");
                    while ($s = $staffs->fetch_assoc()) {
                        $selected = ($selected_staff == $s['id']) ? "selected" : "";
                        echo "<option value='".$s['id']."' $selected>".$s['name']."</option>";
                    }
                    ?>
                </select>
            </form>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Hairstyle</th>
                    <th>Barber/Stylist</th>
                    <th>Appointment</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $where = "";
                if ($selected_staff != '') {
                    $where = "WHERE bookings.staff_id='$selected_staff'";
                }

                $res = $conn->query("
                SELECT 
                    u1.name AS customer_name,
                    u2.name AS staff_name,
                    hairstyles.name AS style_name,
                    bookings.date,
                    bookings.time,
                    bookings.status,
                    bookings.created_at
                FROM bookings
                JOIN users u1 ON bookings.user_id = u1.id
                JOIN users u2 ON bookings.staff_id = u2.id
                JOIN hairstyles ON bookings.hairstyle_id = hairstyles.id
                $where
                ORDER BY bookings.id DESC
                ");

                if ($res->num_rows == 0) {
                    echo "<tr><td colspan='5' style='text-align:center; padding:50px; color:#999;'>No bookings found.</td></tr>";
                }

                while ($row = $res->fetch_assoc()) {
                    echo "<tr>
                    <td><span class='customer-name'>".$row['customer_name']."</span></td>
                    <td><span class='style-tag'>".$row['style_name']."</span></td>
                    <td>
                        <div style='display:flex; align-items:center; gap:8px;'>
                            <i data-lucide='user' size='14' style='color:#ccc'></i>
                            ".$row['staff_name']."
                        </div>
                    </td>
                    <td>
                        <div class='date-info'>
                            <strong>".date('d M Y', strtotime($row['date']))."</strong><br>
                            ".date('h:i A', strtotime($row['time']))."
                        </div>
                    </td>
                    <td>
                        <span class='badge ".$row['status']."'>
                            ".$row['status']."
                        </span>
                    </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>